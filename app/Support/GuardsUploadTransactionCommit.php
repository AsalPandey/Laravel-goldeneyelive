<?php

namespace App\Support;

interface GuardsUploadTransactionCommit
{
    public function protectNativeCommit(UploadTransactionAttempt $attempt): void;

    public function retireNativeCommit(UploadTransactionAttempt $attempt): void;
}
