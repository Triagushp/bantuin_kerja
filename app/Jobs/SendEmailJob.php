<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Mail\SendEmailTest;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $data;
    public $pesen;
    public $hours;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data, $pesen,$hours)
    {
        $this->data  = $data;
        $this->pesen = $pesen;
        $this->hours = $hours;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $email = new SendEmailTest($this->data);
        Mail::to($this->pesen)->later(now()->addSeconds($this->hours), $email);
        //Mail::to($this->pesen)->queue($email);
    }
}
