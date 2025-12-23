<?php

namespace modmore\Commerce\Frontend;

class ResponseError
{
    protected $message;
    protected $code;

    /**
     * ResponseError object encapsulates error messages for a Response.
     *
     * @param string $message
     * @param int $code
     * @param string $field
     */
    public function __construct($message, $code, $field = '')
    {
        $this->message = $message;
        $this->code = $code;
        $this->field = $field;
    }

    public function getAsString()
    {
        $result = array();
        if (!empty($this->code) && $this->code !== 0) {
            $result[] = '[' . $this->code . ']';
        }
        if (!empty($this->message)) {
            $result[] = $this->message;
        }

        return implode(' ', $result);
    }

    public function toArray()
    {
        return array(
            'message' => $this->getMessage(),
            'code' => $this->getCode(),
            'field' => $this->getField(),
        );
    }

    /**
     * @return mixed
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * @return int
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * @return string
     */
    public function getField()
    {
        return $this->field;
    }
}
