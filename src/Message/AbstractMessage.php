<?php

namespace Summer\MessageNotify\Message;

abstract class AbstractMessage
{
    /**
     * @var string
     */
    protected string $title;

    /**
     * @var string
     */
    protected string $content;

    /**
     * @var array
     */
    protected array $at = [];

    protected bool $isAtAll = false;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): self
    {
        $this->content = $content;
        return $this;
    }

    public function getAt(): array
    {
        return $this->at;
    }

    public function setAt(array $at): self
    {
        $this->at = $at;
        return $this;
    }

    public function isAtAll(): bool
    {
        return $this->isAtAll;
    }

    public function atAll(): self
    {
        $this->isAtAll = true;
        return $this;
    }

    abstract public function getBody(): array;
}