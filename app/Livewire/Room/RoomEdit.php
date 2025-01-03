<?php

namespace App\Livewire\Room;

use App\Models\photo;
use App\Models\room;
use App\Models\Subroom;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class RoomEdit extends Component
{
    use WithFileUploads;
    
    #[Rule('required|string|min:5')]
    public $name;
    
    #[Rule('required|string')]
    public $type;
    
    #[Rule('required|numeric')]
    public $number_of_bed;
    
    #[Rule('required|string')]
    public $amenities;
    
    #[Rule('required|numeric')]
    public $max_occupancy;
    
    #[Rule('required|boolean')]
    public $smoking_policy;
    
    #[Rule('required|string')]
    public $accessibility_features;
    
    #[Rule('required')]
    public $rate;
    
    #[Rule('required|string')]
    public $description ;

    public $room_count;
    public $room = [];
    public $foto = [];
    public $fotos = [];
    public $oldfotos,$oldname,$oldroom;
    public function addRoom(){
        $this->room[] = [
            'name' => '',
            'rate' => $this->rate
        ];
    }
    public function removeRoom($index){
        unset($this->room[$index]);
    }
    public function mount($name){
        $room = room::whereName($name)->first();
        $this->name = $room->name;
        $this->type = $room->type;
        $this->number_of_bed = $room->number_of_bed;
        $this->amenities = $room->amenities;
        $this->max_occupancy = $room->max_occupancy;
        $this->smoking_policy = $room->smoking_policy;
        $this->accessibility_features = $room->accessibility_features;
        $this->rate = $room->rate;
        $this->description = $room->description;
        $this->room = $room->sub->toArray();
        $this->fotos = $room->photos->pluck('name','id')->toArray();
        $this->oldfotos = $room->photos->pluck('name','id')->toArray();
        $this->oldroom = $room;
        $this->oldname = $name;
    }
    public function updated($name){
        if($name == 'rate'){
           foreach($this->room as $index => $room){
             $this->room[$index]['rate'] = $this->rate; 
           }
        }
    }
    

    public function save(){
        $this->validate([
            'room.*.name' => 'required',
            'room.*.rate' => 'required'
        ]);
        if($this->name != $this->oldname){
            $this->validate([
                'name' => 'required|unique:rooms'
            ]);
        }
        $data = $this->validate();
        $data['rate'] = str_replace(['Rp. ', '.'], '', $this->rate);
        
        $data['hotel_id'] = auth()->user()->hotel->id;
        $room = room::whereName($this->oldname)->first();
        $room->update($data);
        $this->saveFoto($room->id ,"room"); 

        $no_delete = [];
        foreach ($this->room as $index => $r) {
            if(in_array($index,$this->oldroom->sub->pluck('id')->toArray())){
                $no_delete[] = $index;
                Subroom::updateOrCreate([ 'id' => $index ,'room_id' => $room->id ],[ 'room_id' => $room->id,'name' => $r['name'],'rate' => str_replace(['Rp. ', '.'], '', $r['rate']), ]);    
            }else{
                $Subroom = Subroom::create([ 'room_id' => $room->id,'name' => $r['name'],'rate' => str_replace(['Rp. ', '.'], '', $r['rate']), ]); 
                $no_delete[] = $Subroom->id;
            }
            
        }
        // create where id not in [1,2,3]?
        Subroom::whereNotIn('id',$no_delete)->whereRoomId($room->id)->delete();
        session()->flash('success','Room '.$this->name.' Edit successfully.');
        return $this->redirect('/room/'.$room->name.'/detail',navigate: true);
    }
    

    public function updatedFoto()
    {
        $this->validate([
            'foto.*' => 'image|max:1024', // Contoh validasi untuk file gambar maksimum 1MB
        ]);
        $this->fotos[] = $this->foto[0];
        $this->foto = null;
    }

    public function addPhoto()
    {
        $this->fotos[] = null; // Menambahkan elemen baru ke array
    }

    public function removePhoto($index)
    {
        unset($this->fotos[$index]);
        // $this->fotos = $this->fotos; // Mengatur ulang kembali array untuk menghindari indeks yang hilang
    }

    public function saveFoto($modelid,$modelname)
    {   $no_delete = [];
        foreach ($this->fotos as $index => $photo) {
            if(in_array($photo,$this->oldfotos)){
                $no_delete[] = $index;
            }else{
                $photo = photo::create([
                    'name' => $photo->store(path:'room'),
                    'model_id' => $modelid,
                    'model' => $modelname
                ]); 
                $no_delete[] = $photo->id;
            }
            
        }
        // create where id not in [1,2,3]?
        $poto = photo::whereNotIn('id',$no_delete)->whereModelId($modelid)->whereModel($modelname)->delete();
    }
}
