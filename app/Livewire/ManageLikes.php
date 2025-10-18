<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Likes;
use App\Events\LikePusher;

class ManageLikes extends Component
{
    public $curtida = 0;
    public $descurtida = 0;
    protected $listeners = ['echo:like-network-pusher,LikePusher' => 'updateFromPusher'];

    public function updateFromPusher($data): void
    {

        $this->curtida = $data['curtida'] ?? $this->curtida;
        $this->descurtida = $data['descurtida'] ?? $this->descurtida;

    }

    public function mount()
    {
        $like = Likes::find(1);

        if ($like) {
            $this->curtida = $like->curtida;
            $this->descurtida = $like->descurtida;
        } else {
            Likes::create(['id' => 1, 'curtida' => 0, 'descurtida' => 0]);
        }
    }

    public function saveLike()
    {
        $this->curtida++;

        Likes::updateOrCreate(
            ['id' => 1],
            ['curtida' => $this->curtida, 'descurtida' => $this->descurtida]
        );

        LikePusher::dispatch($this->curtida, $this->descurtida);
    }

    public function saveDislike()
    {
        $this->descurtida++;

        Likes::updateOrCreate(
            ['id' => 1],
            ['curtida' => $this->curtida, 'descurtida' => $this->descurtida]
        );

        LikePusher::dispatch($this->curtida, $this->descurtida);
    }

    public function render()
    {
        return view('livewire.manage-likes');
    }
}