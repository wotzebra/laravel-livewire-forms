<?php

namespace Codedor\LivewireForms\Traits;

use Illuminate\Validation\ValidationException;

trait HandleFiles
{
    public $files = [];

    /**
     * Livewire accepts an upload for any public property. Only allow uploads
     * for the file fields this form defines, so a form without a file field
     * can not be used to put files on the disk.
     */
    protected function acceptsUploadFor($name): bool
    {
        if (! is_string($name) || strpos($name, 'files.') !== 0) {
            return false;
        }

        return array_key_exists(
            substr($name, strlen('files.')),
            $this->getForm()->fileFieldStack()
        );
    }

    public function saveUploadedFiles($step = null)
    {
        $fileFields = $step
            ? $this->getForm()->stepFileFieldStack($step)
            : $this->getForm()->fileFieldStack();

        // Never store uploads for keys that are not a file field of this form
        $this->files = array_intersect_key(
            $this->files ?? [],
            $this->getForm()->fileFieldStack()
        );

        // Set it to null, otherwise it's an empty string
        foreach (array_keys($fileFields) as $key) {
            $this->fields[$key] = null;
        }

        foreach ($this->files as $key => $file) {
            if (is_array($file)) {
                // Multi upload
                foreach ($file as $value) {
                    $uploadedFile = $this->uploadFile($fileFields[$key] ?? [], $value);
                    $this->fields[$key][] = $uploadedFile->id ?? null;
                }
            } else {
                // Single upload
                $uploadedFile = $this->uploadFile($fileFields[$key] ?? [], $file);
                $this->fields[$key] = $uploadedFile->id ?? null;
            }
        }
    }

    private function uploadFile($field, $file)
    {
        try {
            return $file->upload($field->disk ?? 'public');
        } catch (ValidationException $e) {
            throw ValidationException::withMessages([
                'files.' . $field->getName() => $e->getMessage(),
            ]);
        }
    }
}
