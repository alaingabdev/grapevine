<?php

namespace modmore\Commerce\Admin\Dashboard;

use modmore\Commerce\Admin\Widgets\HtmlWidget;

class LastOrders extends HtmlWidget
{
    public $title = 'commerce.last_5_orders';

    public function getHtml(array $options = [])
    {
        return $this->commerce->view()->render('admin/dashboard/last5orders.twig', [
            'orders' => $this->getLastOrders()
        ]);
    }

    public function getLastOrders()
    {
        $c = $this->adapter->newQuery('comOrder');
        $c->where([
            'test' => $this->commerce->isTestMode(),
            'class_key:IN' => $this->acceptableStates(),
        ]);
        $c->sortby('created_on', 'DESC');
        $c->limit(5);

        $results = [];
        /** @var \comOrder[] $collection */
        $collection = $this->adapter->getCollection('comOrder', $c);
        foreach ($collection as $order) {
            $result = $order->toArray();
            $address = $order->getBillingAddress();
            if ($address) {
                $result['address'] = $address->toArray();
            }
            $results[] = $result;
        }
        return $results;
    }

    /**
     * Returns the accepted states for orders to show
     *
     * @todo make this accept derivative classes as well
     *
     * @return array
     */
    private function acceptableStates(): array
    {
        return ['comProcessingOrder', 'comCompletedOrder'];
    }
}
