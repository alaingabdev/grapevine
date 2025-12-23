<?php

namespace modmore\Commerce\Admin\Orders\Batch;

use comOrder;
use comStatus;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Widgets\HtmlWidget;
use modmore\Commerce\Exceptions\ViewException;

class StatusChange extends Page
{
    public $key = 'orders/batch/status_change';
    public $title = 'commerce.batch_action.status.change';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_change_status'];

    public function setUp()
    {
        $idString = $this->getOption('batchIds');
        $confirmed = $this->getOption('confirmed');

        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle()
        ]);

        if (!$idString && !$confirmed) {
            $section->addWidget(new HtmlWidget($this->commerce, [
                'html' => $this->commerce->view()->render('admin/widgets/messages/failure.twig', [
                    'message' => $this->adapter->lexicon('commerce.batch_action.status.none_selected')
                ]),
            ]));
            $this->addSection($section);
            return $this;
        }

        $orderIds = explode(',', $idString);

        $output = [];
        // If the confirmed option is not set, present status change choices to the user.
        // Otherwise, go ahead with the status changes.
        if (!$confirmed) {
            $rowIdx = 0;
            foreach ($orderIds as $orderId) {
                $order = $this->adapter->getObject(comOrder::class, ['id' => $orderId]);
                if (!$order instanceof comOrder) {
                    continue;
                }

                $this->commerce->setWorkingContext($order->get('context'), true);
                $status = $order->getStatus();

                if ($status) {
                    $row = $this->generateRow($order, $status, $rowIdx);
                    $output[] = $row;
                    $rowIdx++;
                }
            }
            $section->addWidget(new Form($this->commerce, [
                'data' => $output
            ]));
        } else {
            // Check provided change ids against available changes and handle matches.
            if ($changeIds = $this->getStatusChangeIds()) {
                foreach ($changeIds as $orderId => $statusChangeId) {
                    $order = $this->adapter->getObject(comOrder::class, ['id' => $orderId]);
                    if (!$order instanceof comOrder) {
                        continue;
                    }

                    $this->commerce->setWorkingContext($order->get('context'), true);
                    $status = $order->getStatus();

                    if ($status && $availableChanges = $status->getAvailableChanges()) {
                        foreach ($availableChanges as $change) {
                            if ($change->get('id') === (int)$statusChangeId) {
                                $result = $this->handle($status, $change, $order);
                                $output[] = $result;
                            }
                        }
                    }
                }
            }
            $section->addWidget(new ResultsGrid($this->commerce, [
                'results' => $output,
            ]));
        }
        $this->commerce->switchLanguage($this->adapter->getOption('manager_language'));
        $this->addSection($section);

        return $this;
    }

    /**
     * @param int $orderId
     * @param comStatus $status
     * @param int $rowIdx
     * @return array
     * @throws ViewException
     */
    public function generateRow(comOrder $order, comStatus $status, int $rowIdx): array
    {
        $availableChanges = $status->getAvailableChanges();
        // Generate radio button for each available change
        $currentStatusBtn = $this->commerce->view()->render('admin/orders/batch/status_selection.twig', [
            'id' => "order{$order->get('id')}-status{$status->get('id')}",
            'name' => $status->get('name'),
            'group' => $order->get('id'),
            'checked' => '',
            'value' => ''
        ]);

        $changeStatusBtns = '';
        $idx = 0;
        foreach ($availableChanges as $change) {
            $changeStatusBtns .= $this->commerce->view()->render('admin/orders/batch/status_selection.twig', [
                'id' => "order{$order->get('id')}-statuschange{$change->get('id')}",
                'name' => $change->get('name'),
                'group' => $order->get('id'),
                'checked' => $idx === 0 ? 'checked="checked"' : '',
                'value' => $order->get('id') . '-' . $change->get('id')
            ]);
            $idx++;
        }
        if (empty($availableChanges)) {
            $changeStatusBtns = $this->adapter->lexicon('commerce.batch_action.status.none_available');
        }

        return [
            'id' => $order->get('id'),
            'reference' => $order->get('reference'),
            'current' => $currentStatusBtn,
            'to' => $changeStatusBtns,
            'row_class' => $rowIdx % 2 === 0 ? 'even' : 'odd'
        ];
    }

    /**
     * @return array
     */
    public function getStatusChangeIds(): array
    {
        $ids = [];
        foreach ($this->getOptions() as $k => $option) {
            if (empty($option)) {
                continue;
            }

            $optionName = explode('_', $k);
            if ($optionName[0] === 'statuschange') {
                $statusChange = explode('-', $option);

                // Here we're adding the order id as the key and the status change id as the value.
                $ids[$statusChange[0]] = $statusChange[1];
            }
        }
        return $ids;
    }

    /**
     * @param \comStatus $status
     * @param \comStatusChange $change
     * @param \comOrder $order
     * @return array
     */
    public function handle(\comStatus $status, \comStatusChange $change, \comOrder $order): array
    {
        $from = $status->get('name');
        $to = $change->getTargetStatus()->get('name');
        $status = $this->adapter->lexicon('commerce.batch_action.failure');
        $message = $this->adapter->lexicon('commerce.batch_action.status.not_changed_error', [
            'from' => $from,
            'to' => $to,
        ]);

        if ($change->processChange($order)) {
            $status = $this->adapter->lexicon('commerce.batch_action.success');
            $message = $this->adapter->lexicon('commerce.status_changed', [
                'from' => $from,
                'to' => $to,
            ]);
        }

        return [
            'id' => $order->get('id'),
            'status' => $status,
            'from' => $from,
            'to' => $to,
            'message' => $message
        ];
    }
}
