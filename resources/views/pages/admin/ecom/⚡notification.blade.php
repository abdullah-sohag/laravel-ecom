<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Services\OneSignalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

new 
#[Layout('layouts::admin')]
class extends Component
{
    protected $oneSignalService;

    public function boot(OneSignalService $oneSignalService)
    {
        $this->oneSignalService = $oneSignalService;
    }

    public function sendNotification(){

           try {
                $response = $this->oneSignalService->sendToAll(
                'Notification title', 'Notification Message'
                );
        
                if (isset($response['error'])) {
                    dd('error: ' . $response['error']);
                } else {
                    dd('✅ নোটিফিকেশন সফলভাবে পাঠানো হয়েছে!');
                    
                }
        } catch (\Exception $e) {
            dd('❌ ত্রুটি: ' . $e->getMessage());
        }

    }
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Notify' />
    <!-- -/page title -->

    <button wire:click="sendNotification">send</button>
</section>