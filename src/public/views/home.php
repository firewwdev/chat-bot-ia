<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fb">
    <title>Atendimento IA</title>
    <link rel="stylesheet" href="/assets/css/home.css">
</head>
<body>
    <div class="chat-app">
        <header class="topbar">
            <div class="brand-icon" aria-hidden="true">IA</div>
            <div class="brand-copy">
                <h1>Atendimento IA</h1>
                <p>Seu assistente virtual</p>
            </div>
            <a class="dashboard-link" href="/dashboard">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 13h6V4H4v9Zm0 7h6v-4H4v4Zm10 0h6v-9h-6v9Zm0-16v4h6V4h-6Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                </svg>
                <span>Dashboard</span>
            </a>
        </header>

        <main class="conversation" id="conversation" aria-label="Conversa">
            <section class="welcome" id="welcome">
                <div class="welcome-mark" aria-hidden="true">✦</div>
                <h2>Olá! Como posso ajudar?</h2>
                <p>Envie uma mensagem para começar uma conversa.</p>
                <div class="suggestions" aria-label="Sugestões de mensagem">
                    <button class="suggestion" type="button" data-prompt="Como você pode me ajudar?">
                        Como você pode me ajudar?
                    </button>
                    <button class="suggestion" type="button" data-prompt="Explique um assunto de forma simples">
                        Explique um assunto de forma simples
                    </button>
                </div>
            </section>

            <div class="messages" id="messages" role="log" aria-live="polite" aria-relevant="additions"></div>
        </main>

        <footer class="composer-area">
            <form class="composer" id="chat-form" method="POST" action="/chat/send">
                <textarea
                    id="pergunta"
                    name="pergunta"
                    rows="1"
                    maxlength="4000"
                    placeholder="Escreva sua mensagem..."
                    aria-label="Sua mensagem"
                    required
                ></textarea>
                <button class="send-button" type="submit" aria-label="Enviar mensagem">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 19V5m0 0 6 6m-6-6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </form>
            <p class="hint">Enter para enviar · Shift + Enter para pular linha</p>
        </footer>
    </div>

    <script>
        const form = document.querySelector('#chat-form');
        const input = document.querySelector('#pergunta');
        const messages = document.querySelector('#messages');
        const conversation = document.querySelector('#conversation');
        const welcome = document.querySelector('#welcome');
        const sendButton = form.querySelector('button[type="submit"]');
        let isSending = false;

        function scrollToLatest() {
            conversation.scrollTo({
                top: conversation.scrollHeight,
                behavior: 'smooth',
            });
        }

        function addMessage(role, text) {
            const message = document.createElement('article');
            message.className = `message ${role}`;

            const avatar = document.createElement('div');
            avatar.className = 'avatar';
            avatar.setAttribute('aria-hidden', 'true');
            avatar.textContent = role === 'user' ? 'Você' : 'IA';

            const content = document.createElement('div');
            content.className = 'message-content';
            content.textContent = text;

            message.append(avatar, content);
            messages.append(message);
            scrollToLatest();

            return { message, content };
        }

        function renderAssistantText(element, text) {
            const boldPattern = /\*\*([\s\S]+?)\*\*/g;
            let lastIndex = 0;
            let match;

            element.replaceChildren();

            while ((match = boldPattern.exec(text)) !== null) {
                element.append(document.createTextNode(text.slice(lastIndex, match.index)));

                const strong = document.createElement('strong');
                strong.textContent = match[1];
                element.append(strong);
                lastIndex = boldPattern.lastIndex;
            }

            element.append(document.createTextNode(text.slice(lastIndex)));
        }

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const question = input.value.trim();
            if (!question || isSending) {
                return;
            }

            isSending = true;
            sendButton.disabled = true;
            welcome.hidden = true;
            addMessage('user', question);
            input.value = '';
            input.style.height = 'auto';

            const pending = addMessage('assistant pending', 'Pensando');
            const dots = document.createElement('span');
            dots.className = 'typing-dots';
            dots.setAttribute('aria-hidden', 'true');
            dots.innerHTML = '<span></span><span></span><span></span>';
            pending.content.append(dots);

            try {
                const formData = new FormData();
                formData.set('pergunta', question);

                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: { Accept: 'text/html' },
                });

                if (!response.ok) {
                    throw new Error(`O servidor respondeu com erro ${response.status}.`);
                }

                renderAssistantText(pending.content, await response.text());
                pending.message.classList.remove('pending');
            } catch (error) {
                pending.message.classList.remove('pending');
                pending.message.classList.add('error');
                pending.content.textContent = error instanceof Error
                    ? `Não foi possível obter a resposta: ${error.message}`
                    : 'Não foi possível obter a resposta. Tente novamente.';
            } finally {
                isSending = false;
                sendButton.disabled = false;
                input.focus();
                scrollToLatest();
            }
        });

        input.addEventListener('input', () => {
            input.style.height = 'auto';
            input.style.height = `${input.scrollHeight}px`;
        });

        input.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                form.requestSubmit();
            }
        });

        document.querySelectorAll('[data-prompt]').forEach((button) => {
            button.addEventListener('click', () => {
                input.value = button.dataset.prompt;
                input.focus();
                input.dispatchEvent(new Event('input'));
            });
        });
    </script>
</body>
</html>
