<?php

namespace modmore\Commerce\Events;

use modMail;
use comOrder;
use comOrderMessage;
use modmore\Commerce\Dispatcher\Event;

/**
 *
 * @package modmore\Commerce\Events
 */
class Mail extends Event
{
    protected $mail;
    protected $order;
    protected $message;

    public function __construct(modMail $mail, comOrder $order, comOrderMessage $message)
    {
        $this->mail = $mail;
        $this->order = $order;
        $this->message = $message;
    }

    /**
     * Attaches a file to the email and saves the path in comOrderMessage
     * Optional: set the second parameter to true to store the full file contents in the database.
     * (This could get big rather fast...)
     *
     * @param string $filePath (absolute path)
     * @param bool $storeContents
     */
    public function attach(string $filePath, bool $storeContents = false)
    {
        $this->mail->attach($filePath);
        $attachments = $this->message->getProperty('attachments');
        if (!is_array($attachments)) {
            $attachments = [];
        }

        // Only store file contents in comOrderMessage if specified.
        if ($storeContents) {
            $parts = explode('/', $filePath);
            $attachments[] = [
                'filepath' => $filePath,
                'filename' => end($parts),
                'contents' => base64_encode(file_get_contents($filePath))
            ];
        } else {
            $attachments[] = $filePath;
        }

        $this->message->setProperty('attachments', $attachments);
    }

    /**
     * Removes all attachments
     */
    public function clearAttachments()
    {
        $this->mail->clearAttachments();
        $this->message->setProperty('attachments', []);
    }

    /**
     * Sets the mail recipient.
     * This will overwrite any current "to" addresses with the new recipient.
     *
     * @param string $email
     * @param string $name
     */
    public function setRecipient(string $email, string $name)
    {
        $this->mail->addresses['to'] = [];
        $this->mail->address('to', $email, $name);
        $this->message->set('recipient', $email);
    }

    /**
     * Adds a recipient to the mail.
     * This can be of the following types: to, cc, bcc, reply-to
     * A recipient cannot be added if it is already set as the primary recipient.
     *
     * @param string $type
     * @param string $email
     * @param string $name
     */
    public function addRecipient(string $type, string $email, string $name)
    {
        if (in_array($type, ['to', 'cc', 'bcc', 'reply_to'])) {
            if ($email !== $this->message->get('recipient')) {
                $this->mail->address($type, $email, $name);
                $properties = $this->message->getProperties();
                if (!is_array($properties)) {
                    $properties = [];
                }
                if (!is_array($type)) {
                    $properties[$type] = [];
                }
                $properties[$type][] = [
                    'name' => $name,
                    'email' => $email
                ];
                $this->message->setProperties($properties, false);
            }
        }
    }

    /**
     * Retrieves the body of the mail.
     *
     * @return string|null
     */
    public function getBody(): string
    {
        return $this->mail->get(modMail::MAIL_BODY);
    }

    /**
     * Sets the body of the mail.
     *
     * @param string $body
     */
    public function setBody(string $body)
    {
        $this->mail->set(modMail::MAIL_BODY, $body);
        $this->message->set('content', $body);
    }

    /**
     * Retrieves the current comOrderMessage instance.
     *
     * @return comOrderMessage
     */
    public function getMessage(): comOrderMessage
    {
        return $this->message;
    }

    /**
     * Retrieves the current comOrder instance.
     *
     * @return comOrder
     */
    public function getOrder(): comOrder
    {
        return $this->order;
    }
}
