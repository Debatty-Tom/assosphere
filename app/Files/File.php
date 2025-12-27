<?php

namespace App\Files;

use Illuminate\Support\Facades\Storage;

class File
{
    const DEFAULT_DISK = 'local';
    const DEFAULT_DIRECTORY = 'file';

    public function __construct(
        public readonly string $disk,
        public readonly string $directory,
        public readonly string $filename,
    ) {}

    static public function of(string $diskPath, ?string $disk = null): static
    {
        $parts = pathinfo($diskPath);

        return new static($disk ?? static::DEFAULT_DISK, $parts['dirname'], $parts['basename']);
    }

    public function filename(): string
    {
        return $this->filename;
    }

    public function diskPath(): string
    {
        return $this->directory . '/' . $this->filename;
    }

    public function fullPath(): string
    {
        return Storage::disk($this->disk)->path($this->diskPath());
    }

    public function ensureDirectoryExists(): self
    {
        if (!Storage::disk($this->disk)->exists($this->directory)) {
            Storage::disk($this->disk)->makeDirectory($this->directory);
        }

        return $this;
    }

    public function moveTo(File $that): static
    {
        Storage::disk($that->disk)->put(
            $that->diskPath(),
            Storage::disk($this->disk)->get($this->diskPath())
        );

        return $that;
    }

    static public function upload(File $file)
    {
        return new static(static::DEFAULT_DISK, static::DEFAULT_DIRECTORY, $file->filename);
    }

    public function clearTemp($file): self
    {
        Storage::disk($file->disk)->delete('temp/' . $file->filename);

        return $this;
    }

    public function clearFile(): self
    {
        Storage::disk($this->disk)->delete($this->diskPath());

        return $this;
    }
}
