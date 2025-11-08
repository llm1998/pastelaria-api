<?php

namespace App\Services\Base64;

class DecodedFile
{
    private $data;
    private $mimeType;
    private $mainType;
    private $subType;
    
    public function __construct(string $data, string $mimeType, string $mainType, string $subType)
    {
        $this->data = $data;
        $this->mimeType = $mimeType;
        $this->mainType = $mainType;
        $this->subType = $subType;
    }
    
    public function getData(): string
    {
        return $this->data;
    }
    
    public function getMimeType(): string
    {
        return $this->mimeType;
    }
    
    public function getMainType(): string
    {
        return $this->mainType;
    }
    
    public function getSubType(): string
    {
        return $this->subType;
    }
    
    public function getSize(): int
    {
        return strlen($this->data);
    }
    
    public function getExtension(): string
    {
        return $this->subType;
    }
    
    public function isImage(): bool
    {
        return $this->mainType === 'image';
    }
}