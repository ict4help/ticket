<?php

namespace App\Console\Commands;

use App\Services\ImapService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('tickets:fetch-emails')]
#[Description('Fetch emails from IMAP server')]
class FetchEmailsCommand extends Command
{
    public function handle(ImapService $imap): int
    {
        $imap->fetch();

        return self::SUCCESS;
    }
}