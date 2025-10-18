<section class="section-social-icons">

    <div class="buttons">
        <button class="button-like" wire:click="saveLike">
            @if(!empty($curtida))
                <div class="circle">
                    <p>{{ $curtida }}</p>
                </div>
            @endif
            <img src="{{ asset('assets/image/like.png') }}">
        </button>
        <button class="button-dislike" wire:click="saveDislike">
            @if(!empty($descurtida))
                <div class="circle">
                    <p>{{ $descurtida }}</p>
                </div>
            @endif
            <img src="{{ asset('assets/image/dislike.png') }}">
        </button>
    </div>

</section>


@livewireScripts
<script>

    window.onload = function () {
        Echo.channel('like-network-pusher')
            .listen('LikePusher', (e) => {
                console.log('Nova mensagem recebida:', e);
                Livewire.dispatch('likeUpdated', {
                    curtida: e.curtida,
                    descurtida: e.descurtida
                });
            });
    }


</script>