<?php
namespace MiMFa\Plugin;

class IranKish extends \MiMFa\Library\Revise
{
    /**
     * Get this code from the IranKish official website https://www.irankish.com
     * @category Security
     * @field Text
     */
    public string|null $Terminal = null;
    /**
     * @category Security
     * @field Text
     */
    public string|null $AcceptorCode = null;
    /**
     * @category Security
     * @field Password
     */
    public string|null $AcceptorPassword = null;
}