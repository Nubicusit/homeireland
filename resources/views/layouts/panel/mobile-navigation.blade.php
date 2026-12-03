<header class="account-mobile-header">
    <a href="{{ url('/') }}" aria-label="HomeIreland home">
        <img src="{{ asset('website/images/homeireland log06.svg') }}" alt="HomeIreland" width="164">
    </a>

    <details class="account-mobile-menu">
        <summary>Menu</summary>
        <nav aria-label="Account navigation">
            <a href="{{ route('home') }}">Dashboard</a>
            <a href="{{ route('myprofile') }}">Profile</a>
            <a href="{{ route('display_property') }}">Properties</a>
            <a href="{{ route('Automobiles') }}">Automobiles</a>
            <a href="{{ url('/display_ads') }}">Advertisements</a>
            <a href="{{ route('home', ['section' => 'chat']) }}#support-chat">Chat</a>
            @if(auth()->user()->isAgent())
                <a href="{{ route('myslots') }}">My Slots</a>
            @endif
            <a href="{{ url('/Enquiries') }}">Enquiries</a>
            <a href="{{ url('/payments_history') }}">Payment History</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Log out</button>
            </form>
        </nav>
    </details>
</header>

<script>
    (() => {
        const menu = document.querySelector('.account-mobile-menu');
        const toggles = [...document.querySelectorAll('.account-desktop-toggle')];
        const setExpanded = (button, open) => {
            const panel = document.getElementById(button.getAttribute('aria-controls'));
            panel.classList.toggle('active', open);
            button.setAttribute('aria-expanded', String(open));
        };
        toggles.forEach(button => button.addEventListener('click', () => {
            const open = button.getAttribute('aria-expanded') === 'false';
            toggles.forEach(other => setExpanded(other, open && other === button));
        }));
        document.addEventListener('keydown', event => {
            if (event.key !== 'Escape') {
                return;
            }
            if (menu.open) {
                menu.open = false;
                menu.querySelector('summary').focus();
            }
            const active = toggles.find(button => button.getAttribute('aria-expanded') === 'true');
            if (active) {
                setExpanded(active, false);
                active.focus();
            }
        });
        document.addEventListener('click', event => {
            if (menu.open && !menu.contains(event.target)) {
                menu.open = false;
            }
            toggles.filter(button => !button.parentElement.contains(event.target))
                .forEach(button => setExpanded(button, false));
        });
        menu.querySelectorAll('nav a').forEach(link => link.addEventListener('click', () => {
            menu.open = false;
        }));
    })();
</script>
