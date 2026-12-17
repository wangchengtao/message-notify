<?php

namespace Summer\MessageNotify\Channel;

use Summer\MessageNotify\Exception\NotifyException;
use Summer\MessageNotify\Message\AbstractMessage;
use Psr\Http\Message\ResponseInterface;

class Dingtalk extends AbstractChannel
{
    /**
     * @var string
     */
    protected string $baseUrl = 'https://oapi.dingtalk.com/robot/send';

    public function isEnabled(): bool
    {
        return (bool)($this->config['enable'] ?? true);
    }

    public function notify(AbstractMessage $message): ResponseInterface
    {
        if ($this->config['auth_type'] === 'keyword') {
            return $this->getClient()->post($this->baseUrl, [
                'query' => [
                    'access_token' => $this->config['access_token'],
                ],
                'json' => $this->getPayload($message),
            ]);
        }

        if ($this->config['auth_type'] === 'sign') {
            return $this->getClient()->post($this->baseUrl, [
                'query' => $this->getQuery(),
                'json' => $this->getPayload($message),
            ]);
        }

        throw new NotifyException('安全设置仅支持 keyword, sign');
    }


    public function handleResponse(ResponseInterface $response): void
    {
        $res = json_decode($response->getBody(), true);

        if ($res['errcode'] !== 0) {
            throw new NotifyException($res['errmsg']);
        }
    }

    protected function getQuery(): array
    {
        $timestamp = time() * 1000;

        $str = hash_hmac('sha256', $timestamp ."\n". $this->config['secret'], $this->config['secret'], true);
        $sign = urlencode(base64_encode($str));

        return [
            'access_token' => $this->config['access_token'],
            'timestamp' => $timestamp,
            'sign' => $sign,
        ];
    }

    protected function getPayload(AbstractMessage $message): array
    {
        $body = $message->getBody();

        if (!$message->isAtAll() &&
            count($message->getAt()) == 0 &&
            count($this->config['at']) > 0
        ) {
            $body['at']['atMobiles'] = $this->config['at'];
        }

        return $body;
    }
}