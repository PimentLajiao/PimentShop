<?php

namespace App\Message;

/**
 * Dispatched to trigger a background export of every product to CSV.
 * Carries no data: the handler always (re)writes the same file, so the
 * admin's "download last export" link stays valid across runs.
 */
final class ExportProductsCsvMessage
{
}
