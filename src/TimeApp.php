<?php

namespace LabComposer;

use Carbon\Carbon;

class TimeApp
{
    public function showDate(): string
    {
        return "Поточна дата і час: " . Carbon::now()->format('d.m.Y H:i:s') . "<br>";
    }
}
