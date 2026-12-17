{{--
    Custom flash toast.
    Controller: return redirect()->route('...')->with('success', 'Message');
    Types: success, error, warning, info
    3 second baad apne aap hide ho jata hai (hover karne par ruk jata hai).
--}}
@php
    $flashTypes = [
        'success' => ['title' => 'Success', 'icon' => 'bi-check-lg'],
        'error'   => ['title' => 'Error',   'icon' => 'bi-x-lg'],
        'warning' => ['title' => 'Warning', 'icon' => 'bi-exclamation-lg'],
        'info'    => ['title' => 'Info',    'icon' => 'bi-info-lg'],
    ];
@endphp

<div class="flash-stack">
    @foreach ($flashTypes as $type => $cfg)
        @foreach ((array) session($type, []) as $message)
            <div class="flash-toast flash-{{ $type }}" role="alert">
                <span class="flash-icon"><i class="bi {{ $cfg['icon'] }}"></i></span>
                <div class="flash-body">
                    <div class="flash-title">{{ $cfg['title'] }}</div>
                    <div class="flash-text">{{ $message }}</div>
                </div>
                <button type="button" class="flash-close" aria-label="Close"><i class="bi bi-x"></i></button>
                <span class="flash-progress"></span>
            </div>
        @endforeach
    @endforeach
</div>

@once
@push('styles')
<style>
    .flash-stack {
        position: fixed;
        top: 75px;
        right: 20px;
        z-index: 1080;
        display: flex;
        flex-direction: column;
        gap: 10px;
        pointer-events: none;
    }
    .flash-toast {
        --flash-color: #21A1FC;
        --flash-soft: #EAF3FF;
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        width: 320px;
        max-width: calc(100vw - 40px);
        padding: 12px 14px 14px;
        background: #ffffff;
        border-radius: 12px;
        border-left: 4px solid var(--flash-color);
        box-shadow: 0 10px 30px rgba(1, 41, 112, 0.15);
        overflow: hidden;
        pointer-events: auto;
        animation: flash-in 0.4s cubic-bezier(0.21, 1.02, 0.73, 1) forwards;
    }
    .flash-success { --flash-color: #2EB872; --flash-soft: #E6F7EE; }
    .flash-error   { --flash-color: #E5484D; --flash-soft: #FDECEC; }
    .flash-warning { --flash-color: #F5A524; --flash-soft: #FFF4DE; }
    .flash-info    { --flash-color: #21A1FC; --flash-soft: #EAF3FF; }

    .flash-icon {
        flex-shrink: 0;
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--flash-soft);
        color: var(--flash-color);
        font-size: 18px;
    }
    .flash-body { flex: 1; min-width: 0; }
    .flash-title {
        font-family: "Poppins", sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: #012970;
        line-height: 1.2;
    }
    .flash-text {
        font-size: 13px;
        color: #6c757d;
        margin-top: 2px;
        word-wrap: break-word;
    }
    .flash-close {
        flex-shrink: 0;
        border: 0;
        background: transparent;
        color: #adb5bd;
        font-size: 20px;
        line-height: 1;
        padding: 0;
        cursor: pointer;
        transition: color 0.2s;
    }
    .flash-close:hover { color: #495057; }
    .flash-progress {
        position: absolute;
        left: 0;
        bottom: 0;
        height: 3px;
        width: 100%;
        background: var(--flash-color);
        transform-origin: left;
        animation: flash-progress 3s linear forwards;
    }
    .flash-toast:hover .flash-progress { animation-play-state: paused; }
    .flash-toast.flash-hide { animation: flash-out 0.35s ease-in forwards; }

    @keyframes flash-in {
        from { opacity: 0; transform: translateX(110%); }
        to   { opacity: 1; transform: translateX(0); }
    }
    @keyframes flash-out {
        from { opacity: 1; transform: translateX(0); }
        to   { opacity: 0; transform: translateX(110%); }
    }
    @keyframes flash-progress {
        from { transform: scaleX(1); }
        to   { transform: scaleX(0); }
    }
</style>
@endpush

@push('scripts')
<script>
    document.querySelectorAll('.flash-toast').forEach(function (toast) {
        function hide() {
            if (toast.classList.contains('flash-hide')) return;
            toast.classList.add('flash-hide');
            toast.addEventListener('animationend', function () { toast.remove(); }, { once: true });
        }
        // Progress bar khatam hote hi (3 sec) hide; hover par progress ruk jata hai
        toast.querySelector('.flash-progress').addEventListener('animationend', hide);
        toast.querySelector('.flash-close').addEventListener('click', hide);
    });
</script>
@endpush
@endonce
