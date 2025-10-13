<?php

namespace App\Console\Commands;

use App\Models\Team;
use Illuminate\Console\Command;

class ResetRooms extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rooms:reset';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setzt alle Teams in Räumen zurück (Teams rauswerfen)';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Team::query()->update(['room_id' => null, 'place' => null]);
        $this->info('Alle Räume wurden erfolgreich zurückgesetzt!');
    }
}
