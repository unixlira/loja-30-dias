<footer class="rodape">
    <div class="container">
        <a href="{{ route('home') }}" class="logo rodape-logo">
            <img src="{{ asset('img/logo.svg') }}" alt="" width="36" height="36">
            Ferra<span>Kora</span>
        </a>

        <div class="rodape-colunas">
            <div>
                <h3>Central de atendimento</h3>
                <ul>
                    <li><a href="https://wa.me/5511927206026">WhatsApp (11) 92720-6026</a></li>
                    <li><a href="mailto:contato@ferrakora.com">contato@ferrakora.com</a></li>
                    <li>São Paulo - SP</li>
                </ul>
            </div>

            <div>
                <h3>Institucional</h3>
                <ul>
                    <li><a href="{{ route('sobre') }}">Quem somos</a></li>
                    <li><a href="{{ route('produtos.index') }}">Todos os produtos</a></li>
                    {{-- As páginas de política entram nas próximas aulas --}}
                    <li>Política de privacidade</li>
                    <li>Trocas e devoluções</li>
                </ul>
            </div>

            <div>
                <h3>Formas de pagamento</h3>
                <ul class="pagamentos">
                    <li>Pix</li>
                    <li>Visa</li>
                    <li>Mastercard</li>
                    <li>Elo</li>
                    <li>Amex</li>
                    <li>Boleto</li>
                </ul>
            </div>
        </div>

        <div class="rodape-base">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }} · Loja de exemplo da série Loja Laravel em 30 dias.</p>

            <div class="redes">
                {{-- Troque o # pelo endereço dos perfis da sua loja --}}
                <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
                <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M15 3h-2a4 4 0 0 0-4 4v3H7v4h2v7h4v-7h3l1-4h-4V7a1 1 0 0 1 1-1h2z"/></svg></a>
                <a href="#" aria-label="TikTok"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 3v11a4 4 0 1 1-4-4"/><path d="M14 3c0 3 2.5 5 5 5"/></svg></a>
            </div>
        </div>
    </div>
</footer>
