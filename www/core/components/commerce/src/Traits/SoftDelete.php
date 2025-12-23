<?php

namespace modmore\Commerce\Traits;

trait SoftDelete
{
    protected $isRemovable = false;

    public function setRemovable($value = true)
    {
        $this->isRemovable = (bool)$value;
    }

    /**
     * Overridden remove() function to prevent removal of objects, unless $method->setRemovable() is called first.
     *
     * Payment methods are referred to in reports and in transactions. If payment methods are removed
     * completely, that means those reports and transactions cannot show what they were for. The soft delete
     * that is built-in instead will make sure the object is marked as removed, while keeping the information.
     *
     * @param array $ancestors
     * @return bool
     */
    public function remove(array $ancestors = array())
    {
        if ($this->isRemovable) {
            return parent::remove($ancestors);
        }

        if (!$this->get('removed')) {
            $this->set('removed', true);
            $this->set('removed_on', time());
            $this->set('removed_by', $this->adapter->getUser() ? $this->adapter->getUser()->get('id') : 0);
            return $this->save();
        }

        return false;
    }
}
