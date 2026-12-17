<?php
namespace Summer\MessageNotify\Channel;

use GuzzleHttp\Client;
use Summer\MessageNotify\Contract\NotifyInterface;
use Summer\MessageNotify\Exception\NotifyException;
use Psr\Http\Message\ResponseInterface;
use Summer\MessageNotify\Message\AbstractMessage;

abstract class AbstractChannel implements NotifyInterface
{
    /**
     * @var array
     */
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function getClient(): Client
    {
        return new Client();
    }

    public function send(AbstractMessage $message): void
    {
        if (!$this->isEnabled()) {
            return;
        }

        $res = $this->notify($message);
        $this->handleResponse($res);
    }

    /**
     * 通道开关, 默认开启, 关闭时不发送消息
     */
    public function isEnabled(): bool
    {
        return true;
    }

    /**
     * @throws NotifyException
     */
    abstract public function handleResponse(ResponseInterface $response): void;
}