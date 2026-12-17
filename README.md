## 消息通知组件

## 功能
* 支持多种通道(钉钉群机器人 飞书群机器人 企业微信群机器人)
* 支持扩展自定义通道
* 支持通道开关(默认开启)

## 环境要求
* php: >= 7.4

## 安装
```bash
composer require wangchengtao/message-notify
```

## 使用
```php
$channel = new Dingtalk([
    'enable' => true, // 通道开关, 默认 true; 为 false 时静默跳过, 不发送消息
    'access_token' => 'xxxxxxxxxxxxx',
    'auth_type' => 'sign', // 安全设置类型: keyword | sign
    'keyword' => '异常', // 当 auth_type 为 keyword 时，必填
    'secret' => 'xxxxxxxxxxxxxxxxxxxx', // 当 auth_type 为 sign 时，必填
    'at' => [], // 当 message 对象未指定@人员时，此为默认值
]);

$client = new Client($channel);

// 文本格式
$text = new DingtalkText();
$text->setTitle('测试');
$text->setContent('异常测试');
$text->setAt([
    '187*****897',
]);

$client->send($text);

// markdown 格式
$markdown = new DingtalkMarkdown();
$markdown->setTitle('Markdown消息标题');
$markdown->setContent("#### 这是Markdown消息内容 \n ![图片](https://example.com/image.png)");
$markdown->atAll();

$client->send($markdown);
```

## 效果图
![效果图](assets/text.png)
![效果图](assets/markdown.png)

## 通道开关
每个通道都支持 `enable` 开关配置, 不配置时默认为开启。关闭后 `send()` 静默跳过: 不发起请求, 也不抛异常。

```php
$channel = new Feishu([
    'enable' => false, // 关闭该通道
    'access_token' => 'xxxxxxxxxxxxx',
    'secret' => 'xxxxxxxxxxxxxxxxxxxx',
]);

$client = new Client($channel);
$client->send($message); // 不会发送
```

## 自定义通道
* 所有自定义通道继承自 `AbstractChannel`
* 所有自定义消息继承自 `AbstractMessage`
* `AbstractChannel::isEnabled()` 默认返回 `true`, 即通道默认开启; 需要开关能力的通道覆写该方法, 从 `$this->config` 读取自己的配置项即可, `send()` 会在发送前统一判断

```php
use Summer\MessageNotify\Channel\AbstractChannel;
use Summer\MessageNotify\Message\AbstractMessage;

class CustomChannel extends AbstractChannel
{
    public function handleResponse(ResponseInterface $response): void
    {
        // 
    }
    
    public function notify(AbstractMessage $message): ResponseInterface
    {
        // 
    }

    public function isEnabled(): bool
    {
        return (bool)($this->config['enable'] ?? true);
    }
}

class CustomMessage extends AbstractMessage
{
    public function getBody() : array
    {
        //
    }
}

$message = new CustomMessage();
$message->setTitle('自定义标题');
$message->setContent('自定义消息');

$channel = new CustomChannel([
    'enable' => true,
    'access_token' => 'xxxxxxxxxxxxx',
]);

$client = new Client($channel);

$client->send($text);
```