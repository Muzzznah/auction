<?php

namespace App\Lib;

use App\Exceptions\MailException;

class Mail {

    /**
     * @throws MailException
     */
    public static function sendMail(string $to, string $subject, string $body): bool {

        // headers (from PDF page 3)
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=iso-8859-1" . "\r\n";

        // send email
        $result = mail($to, $subject, $body, $headers);

        // check if failed
        if (!$result) {
            throw new MailException("Internal Error: Cannot send mail");
        }

        return $result;
    }
}