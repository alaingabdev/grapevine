<?php

namespace modmore\Commerce\Frontend;

/**
 * The Response object is an abstraction of the response for the frontend checkout.
 *
 * It's primary goal is to abstract away certain implications of a controller (errors, redirects for the user and
 * success or failure messages) from the full output. In most use cases, the response output will be simply returned
 * to the user, but in cases like AJAX you can check what the response actually contains as well.
 *
 * Class Response
 * @package modmore\Commerce\Frontend
 */
class Response
{
    /**
     * The Commerce instance.
     *
     * @var \Commerce
     */
    protected $commerce;

    /**
     * The adapter to get stuff from MODX, configuration etc.
     *
     * @var \modmore\Commerce\Adapter\AdapterInterface
     */
    protected $adapter;

    /** @var string Success or failure message, see setMessage */
    protected $message = '';
    /** @var ResponseError[] Errors that occurred during the response generation, see addError */
    protected $errors = array();
    /** @var string The html/markup output for the controller */
    protected $output = '';
    /** @var string An URL to redirect the user to */
    protected $redirect = '';
    /** @var string GET or POST */
    protected $redirectMethod = 'GET';
    /** @var array Redirect data */
    protected $redirectData = array();
    /** @var  \comOrder The order affected by this controller request/response.  */
    protected $order;

    public const ERR_INSUFFICIENT_STOCK = 100;

    /**
     * @param \Commerce $commerce
     * @param \comOrder $order
     */
    public function __construct(\Commerce $commerce, \comOrder $order)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
        $this->order = $order;

        $sessionName = \comOrder::SESSION_NAME . '_msgs';
        if (array_key_exists($sessionName, $_SESSION) && is_array($_SESSION[$sessionName])) {
            $data = $_SESSION[$sessionName];
            if (array_key_exists('message', $data) && is_string($data['message'])) {
                $this->setMessage($data['message'], false);
            }
            if (array_key_exists('errors', $data) && is_array($data['errors'])) {
                foreach ($data['errors'] as $error) {
                    $this->addError($error['message'], $error['code']);
                }
            }
            unset($_SESSION[$sessionName]);
        }
    }

    /**
     * Sets the (HTML) output for the response. Use with setMessage and addError to provide context that can be
     * separately accessed for easier use with e.g. AJAX.
     *
     * @param $markup
     * @param bool|false $append
     * @param string $glue
     * @return $this
     */
    public function setOutput($markup, $append = false, $glue = '<hr>')
    {
        if ($append && !empty($this->output)) {
            $this->output .= $glue . $markup;
        } else {
            $this->output = $markup;
        }
        return $this;
    }

    /**
     * Sets the message for the response. The message in this case is a success or failure message, which is intended
     * to be shown to the user either as alternative to or in combination with the full output.
     *
     * The example use case here is that the Cart controller might set a message of "The selected product was added to
     * your cart successfully" or "Removed item from your cart", which is shown as a banner or alert popup when the
     * action was performed via AJAX.
     *
     * @param string $message
     * @param bool|true $append
     * @param string $glue
     * @return $this
     */
    public function setMessage($message, $append = true, $glue = ' ')
    {
        if ($append && !empty($this->message)) {
            $this->message .= $glue . $message;
        } else {
            $this->message = $message;
        }
        return $this;
    }

    /**
     * Adds an error to the controller output. As with setMessage, the intended purpose here is for the error to be
     * shown separately from the primary output, e.g. with an AJAX request the error might be shown in an alert box
     * or added dynamically to the page, rather than by updating the entire output.
     *
     * @param $message
     * @param int $code
     */
    public function addError($message, $code = 0, $field = '')
    {
        $this->errors[] = new ResponseError($message, $code, $field);
    }

    /**
     * Returns the HTML markup output for the response. This should be the entire output, including any outputted
     * messages, errors and of course templated data.
     *
     * @return string
     */
    public function getOutput()
    {
        return $this->output;
    }

    /**
     * Returns a simple string that indicates the primary result or error. This may contain some inline HTML, but
     * other than that is supposed to be unformatted.
     *
     * @return string
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * Checks if this response has any errors.
     *
     * @return bool
     */
    public function hasErrors()
    {
        return (count($this->errors) > 0);
    }

    /**
     * Returns an array of ResponseError objects that each contain a specific error in the form.
     *
     * @return ResponseError[]
     */
    public function getErrors()
    {
        return $this->errors;
    }

    /**
     * Returns a simple array representation of getErrors. Useful for feeding off the errors to the front-end,
     * though keep in mind it is possible the error contains confidential information (API Keys, paths etc).
     *
     * @return array
     */
    public function getErrorsAsArray()
    {
        $errors = array();
        foreach ($this->errors as $error) {
            $errors[] = $error->toArray();
        }
        return $errors;
    }

    /**
     * Returns the entire response formatted as an array. The array has the following items:
     *
     * - success: boolean
     * - message: string
     * - redirect: false or string containing a url
     * - redirect_method: either GET or POST. When this is POST, you should submit the data in redirect_data to the provided redirect URL
     * - redirect_data: array of key => value pairs of data that needs to be sent with the redirect
     * - errors: array of array objects with errors
     * - output: the full html/markup output
     * - order: an array of order information and items
     *
     * @return array
     */
    public function toArray()
    {
        return array(
            'success' => !$this->hasErrors(),
            'message' => $this->getMessage(),
            'redirect' => $this->getRedirect(),
            'redirect_method' => $this->getRedirectMethod(),
            'redirect_data' => $this->getRedirectData(),
            'errors' => $this->getErrorsAsArray(),
            'output' => $this->getOutput(),
            'order' => $this->getSafeOrderOutput(),
        );
    }

    /**
     * Returns a JSON string representation of toArray().
     *
     * @return string
     */
    public function toJSON()
    {
        return json_encode($this->toArray());
    }

    /**
     * Returns the URL to redirect the user to based on the controller, or false if no redirect is necessary.
     * This makes sure the URL is prefixed with at the very least a slash (absolute url) or the site url.
     *
     * @return string|false
     */
    public function getRedirect()
    {
        if (empty($this->redirect)) {
            return false;
        }
        $redirect = $this->redirect;
        if (
            strpos($redirect, '://') === false
            && !(strpos($redirect, '/') === 0 || strpos($redirect, './') === 0 || strpos($redirect, '../') === 0)
        ) {
            $redirect = $this->commerce->getOption('site_url', null, '/') . $redirect;
        }
        return $redirect;
    }

    /**
     * Sets a redirect url on the response. If this is one of cart, checkout or thanks, it will get the proper
     * URL from MODX for those pages, based on the relevant settings.
     *
     * @param string $redirect
     * @param array $params
     */
    public function setRedirect($redirect, array $params = array())
    {
        switch ($redirect) {
            case 'cart':
                $resource = $this->adapter->getOption('commerce.cart_resource');
                $redirect = $this->adapter->makeResourceUrl($resource, '', $params);
                break;
            case 'checkout':
                $resource = $this->adapter->getOption('commerce.checkout_resource');
                $redirect = $this->adapter->makeResourceUrl($resource, '', $params);
                break;
            default:
                $qs = http_build_query($params);
                $redirect .= !empty($qs) ? '?' . $qs : '';
                break;
        }
        $this->redirect = $redirect;
    }

    /**
     * @return \comOrder
     */
    public function getOrder()
    {
        return $this->order;
    }

    /**
     * @param \comOrder $order
     */
    public function setOrder(\comOrder $order)
    {
        $this->order = $order;
    }

    public function getSafeOrderOutput()
    {
        if (!($this->order instanceof \comOrder)) {
            return [];
        }
        $keys = [
            'subtotal',
            'subtotal_formatted',
            'discount',
            'discount_formatted',
            'tax',
            'tax_formatted',
            'shipping',
            'shipping_formatted',
            'transaction',
            'transaction_formatted',
            'total_ex_tax',
            'total_ex_tax_formatted',
            'total_before_tax',
            'total_before_tax_formatted',
            'total',
            'total_formatted',
            'total_due',
            'total_due_formatted',
            'total_quantity',
            'total_quantity_formatted',
        ];
        $itemKeys = ['id', 'product', 'currency', 'allow_update', 'sku', 'name', 'link', 'description', 'price', 'price_formatted', 'regular_price', 'regular_price_formatted', 'image', 'quantity', 'subtotal','subtotal_formatted', 'discount',  'discount_formatted', 'shipping', 'shipping_formatted', 'total_before_tax', 'total_before_tax_formatted', 'total_ex_tax', 'total_ex_tax_formatted','tax','tax_formatted', 'total', 'total_formatted'];

        $data = $this->order->toArray();
        foreach ($data as $key => $value) {
            if (!in_array($key, $keys, true)) {
                unset($data[$key]);
            }
        }

        $data['items'] = [];

        $items = $this->order->getItems();
        foreach ($items as $item) {
            $itemData = $item->toArray();
            foreach ($itemData as $itemKey => $itemValue) {
                if (!in_array($itemKey, $itemKeys, true)) {
                    unset($itemData[$itemKey]);
                }
            }
            $itemData['adjustments'] = [];
            foreach ($item->getPriceAdjustments('comOrderItemAdjustment') as $adjustment) {
                $adjustmentData = $adjustment->get([
                    'name',
                    'description',
                    'total_change',
                    'currency',
                ]);
                $adjustmentData['total_change_formatted'] = $adjustment->get('total_change_formatted');
                $adjustmentData['type'] = $adjustment instanceof \comOrderItemDiscountAdjustment ? 'discount' : 'extra';
                $itemData['adjustments'][] = $adjustmentData;
            }
            $data['items'][] = $itemData;
        }

        $data['order_fields'] = [];
        foreach ($this->order->getOrderFields() as $orderField) {
            $data['order_fields'][$orderField->getName()] = $orderField->renderForCustomer();
        }

        return $data;
    }

    public function persistMessages()
    {
        $data = [
            'message' => $this->getMessage(),
            'errors' => $this->getErrorsAsArray(),
        ];

        $_SESSION[\comOrder::SESSION_NAME . '_msgs'] = $data;
    }

    public function setRedirectMethod($method = 'GET')
    {
        $this->redirectMethod = $method;
    }

    public function setRedirectData(array $data)
    {
        $this->redirectData = $data;
    }

    /**
     * @return string
     */
    public function getRedirectMethod()
    {
        return $this->redirectMethod;
    }

    /**
     * @return array
     */
    public function getRedirectData()
    {
        return $this->redirectData;
    }

    public function sendRedirect()
    {
        switch ($this->getRedirectMethod()) {
            case 'GET':
                @session_write_close();
                header('Location: ' . $this->getRedirect());
                echo <<<HTML
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <title>Redirecting...</title>
        <style type="text/css">
        body {
            padding: 100px;
            background-color: #03253c;
            color: #fff;
            text-align: center;
            font-family: font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Oxygen-Sans,Ubuntu,Cantarell,"Helvetica Neue",sans-serif;
        }

        #spinner {
          display: inline-block;
          width: 50px;
          height: 50px;
          border: 3px solid rgba(255,255,255,.3);
          border-radius: 50%;
          border-top-color: #fff;
          animation: spin 1s ease-in-out infinite;
          -webkit-animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
          to { -webkit-transform: rotate(360deg); }
        }
        @-webkit-keyframes spin {
          to { -webkit-transform: rotate(360deg); }
        }
        </style>
    </head>
    <body>
        <div id="spinner"></div>
    </body>
</html>
HTML;

                exit();

            case 'POST':
                $hiddenFields = '';
                foreach ($this->getRedirectData() as $key => $value) {
                    $hiddenFields .= sprintf(
                        '<input type="hidden" name="%1$s" value="%2$s" />',
                        htmlentities($key, ENT_QUOTES, 'UTF-8', false),
                        htmlentities($value, ENT_QUOTES, 'UTF-8', false)
                    ) . "\n";
                }

                $output = '<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <title>Redirecting...</title>
        <style type="text/css">
        body {
            padding: 100px;
            background-color: #03253c;
            color: #fff;
            text-align: center;
            font-family: font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Oxygen-Sans,Ubuntu,Cantarell,"Helvetica Neue",sans-serif;
        }

        #spinner {
          display: inline-block;
          width: 50px;
          height: 50px;
          border: 3px solid rgba(255,255,255,.3);
          border-radius: 50%;
          border-top-color: #fff;
          animation: spin 1s ease-in-out infinite;
          -webkit-animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
          to { -webkit-transform: rotate(360deg); }
        }
        @-webkit-keyframes spin {
          to { -webkit-transform: rotate(360deg); }
        }
        </style>
    </head>
    <body onload="document.forms[0].submit();">
        <form action="%1$s" method="post">
            <p>Redirecting to payment page...</p>
            <p>
                %2$s
                <input type="submit" value="Continue" />
            </p>
            <div id="spinner"></div>
        </form>
    </body>
</html>';
                $output = sprintf(
                    $output,
                    htmlentities($this->getRedirect(), ENT_QUOTES, 'UTF-8', false),
                    $hiddenFields
                );

                echo $output;
                @session_write_close();
                exit();
            default:
                return false;
        }
    }
}
