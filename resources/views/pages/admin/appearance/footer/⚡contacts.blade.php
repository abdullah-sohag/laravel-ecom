<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Computed;
use App\Models\footer_address;

new
#[Layout('layouts::admin')]
class extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public $popup = false;
    public $update = false;

    public $address,$phone,$email,$twiter,$facebook,$youtube,$linkdin,$telegram,$instagram;

    public function add(){
        $this->popup = true;
        $this->update = false;
        $this->refresh();
        $this->update_id = '';
    }

    public function close(){
        $this->popup = false;
        $this->refresh();
        $this->update_id = '';
    }

    public function refresh(){
        $this->reset([
            'address',
            'phone',
            'email',
            'twiter',
            'facebook',
            'youtube',
            'linkdin',
            'telegram',
            'instagram'
        ]);
    }

    public function validates(){
        $valid_check = Validator::make(
        [
        'address'=>$this->address,
        'phone'=>$this->phone,
        'email'=>$this->email,
        'twiter'=>$this->twiter,
        'facebook'=>$this->facebook,
        'youtube'=>$this->youtube,
        'linkdin'=>$this->linkdin,
        'telegram'=>$this->telegram,
        'instagram'=>$this->instagram,
        ],
        [
        'address'=>'required',
        'phone'=>'required',
        'email'=>'required',
        'twiter'=>'',
        'facebook'=>'',
        'youtube'=>'',
        'linkdin'=>'',
        'telegram'=>'',
        'instagram'=>'',
        ]
        );
        $valid_check->validate();
    }

    public function add_footer_contacts(){
        $this->validates();

        $newContacts = new footer_address();
        $newContacts->address = $this->address;
        $newContacts->phone = $this->phone;
        $newContacts->email = $this->email;
        $newContacts->twiter = $this->twiter;
        $newContacts->facebook = $this->facebook;
        $newContacts->youtube = $this->youtube;
        $newContacts->linkdin = $this->linkdin;
        $newContacts->telegram = $this->telegram;
        $newContacts->instagram = $this->instagram;
        $newContacts->save();

        $this->popup = false;
        $this->refresh();
        $this->dispatch("swal.msg", title: 'Success', message: "Contacts has been updated Successfully", icon: 'sucess');

    }

    public function editFooterAddress(){
        $this->update = true;
        $this->popup = true;
        
        
        $edit_address = footer_address::first();
        $this->address = $edit_address->address;
        $this->phone = $edit_address->phone;
        $this->email = $edit_address->email;
        $this->twiter = $edit_address->twiter;
        $this->facebook = $edit_address->facebook;
        $this->youtube = $edit_address->youtube;
        $this->linkdin = $edit_address->linkdin;
        $this->telegram = $edit_address->telegram;
        $this->instagram = $edit_address->instagram;
    }

    public function updateFooterContacts(){
        $this->validates();

        $updateAddress = footer_address::first();
        $updateAddress->address = $this->address;
        $updateAddress->phone = $this->phone;
        $updateAddress->email = $this->email;
        $updateAddress->twiter = $this->twiter;
        $updateAddress->facebook = $this->facebook;
        $updateAddress->youtube = $this->youtube;
        $updateAddress->linkdin = $this->linkdin;
        $updateAddress->telegram = $this->telegram;
        $updateAddress->instagram = $this->instagram;

        $updateAddress->update();

        $this->update = false;
        $this->popup = false;
        $this->refresh();
        $this->dispatch("swal.msg", title: 'Success', message: "Footer Address has been updated successfully", icon: 'sucess');
    }

    public function address(){
        return footer_address::first();
    }

};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Footer Contacts' />
    <!-- -/page title -->

    <div class=" row my-2">
        <div>

            <div class="d-flex justify-content-between align-items-center">
                <p class=" h2">Image 
                    @if ($this->address())
                        <button wire:click='editFooterAddress' class="btn btn-primary">Update</button>
                    @else                        
                        <button wire:click='add' class="btn btn-primary">Add</button>
                    @endif
                </p>
            
            </div>

            <!-- poppu form -->
            <div class="position-relative ">
                <div wire:show='popup' class=" position-absolute w-100 secondary-bg primary-color">
                    <div class=" center-flex">
                        <button wire:click='close' class="btn btn-danger">Close</button>
                    </div>
                    <div>
            
                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">Address</label>
                            <textarea class="form-control" wire:model.live.blur='address' cols="15" rows="3"></textarea>                            
                            @error('address')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">Phone</label>
                            <input type="text" class="form-control" wire:model.live.blur='phone' placeholder="contact no">
                            @error('phone')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">Email</label>
                            <input type="text" class="form-control" wire:model.live.blur='email' placeholder="Mail">
                            @error('email')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">Twiter</label>
                            <input type="text" class="form-control" wire:model.live.blur='twiter' placeholder="Twiter">
                            @error('twiter')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">Facebook</label>
                            <input type="text" class="form-control" wire:model.live.blur='facebook' placeholder="facebook">
                            @error('facebook')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">YouTube</label>
                            <input type="text" class="form-control" wire:model.live.blur='youtube' placeholder="youtube">
                            @error('youtube')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">LinkDin</label>
                            <input type="text" class="form-control" wire:model.live.blur='linkdin' placeholder="linkdin">
                            @error('linkdin')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">Telegram</label>
                            <input type="text" class="form-control" wire:model.live.blur='telegram' placeholder="telegram">
                            @error('telegram')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">Instagram</label>
                            <input type="text" class="form-control" wire:model.live.blur='instagram' placeholder="instagram">
                            @error('instagram')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
            
            
            
                        <div class="form-group">
                            <button wire:loading.attr="disabled" @if ($this->update)
                                wire:click='updateFooterContacts'
                                @else
                                wire:click='add_footer_contacts'
                                @endif
                                class="btn btn-primary form-control"> <span wire:loading.remove>Submit</span> <span wire:loading>....</span></button>
                        </div>
            
                    </div>
                </div>
            </div>
            <!-- -/ poppu form -->

            <table class="table table-striped primary-color">
                <tr>
                    <th>Address</th>
                    <td>{{$this->address()?->address}}</td>
                </tr>
                <tr>
                    <th>Phone No</th>
                    <td>{{$this->address()?->phone}}</td>
                </tr>
                <tr>
                    <th>Mail</th>
                    <td>{{$this->address()?->email}}</td>
                </tr>
                <tr>
                    <th>Twiter</th>
                    <td>{{$this->address()?->twiter}}</td>
                </tr>
                <tr>
                    <th>Facebook</th>
                    <td>{{$this->address()?->facebook}}</td>
                </tr>
                <tr>
                    <th>YouTube</th>
                    <td>{{$this->address()?->youtube}}</td>
                </tr>
                <tr>
                    <th>LinkDin</th>
                    <td>{{$this->address()?->linkdin}}</td>
                </tr>
                <tr>
                    <th>Telegram</th>
                    <td>{{$this->address()?->telegram}}</td>
                </tr>
                <tr>
                    <th>Instagram</th>
                    <td>{{$this->address()?->instagram}}</td>
                </tr>
            </table>

        </div>
    </div>
</section>