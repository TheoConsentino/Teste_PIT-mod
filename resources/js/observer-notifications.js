class ObserverNotificationManager {
    constructor() {
        this.isAluno = document.querySelector('meta[name="user-type"]')?.content === 'aluno';
        this.checkInterval = null;
        
        if (this.isAluno) {
            this.init();
        }
    }

    init() {
        this.requestPermission();
        this.startPolling();
    }

    requestPermission() {
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }
    }

    startPolling() {
        this.checkInterval = setInterval(() => {
            this.checkForNotifications();
        }, 3000); // Verificar a cada 3 segundos
    }

    async checkForNotifications() {
        try {
            const response = await fetch('/aluno/notifications/check');
            const notification = await response.json();
            
            if (notification) {
                this.showNotification(notification);
            }
        } catch (error) {
            console.log('Erro ao verificar notificações:', error);
        }
    }

    showNotification(data) {
        this.showPopup(data);
        
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification(`Chamada iniciada - ${data.turma}`, {
                body: `A chamada expira às ${data.expires_at}`,
                icon: '/favicon.ico'
            });
        }
    }

    showPopup(data) {
        const popup = document.createElement('div');
        popup.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
        
        const content = document.createElement('div');
        content.className = 'bg-white rounded-lg p-6 max-w-md mx-4 shadow-xl';
        content.innerHTML = `
            <div class="flex items-center mb-4">
                <div class="bg-blue-100 rounded-full p-2 mr-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7H4l5-5v5z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">Chamada Iniciada!</h3>
            </div>
            <p class="text-gray-600 mb-4">
                A chamada da turma <strong>${this.escapeHtml(data.turma)}</strong> foi iniciada.<br>
                Expira às: <strong>${this.escapeHtml(data.expires_at)}</strong>
            </p>
            <div class="flex space-x-3">
                <a href="/presenca/${this.escapeHtml(data.token)}" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md text-center hover:bg-blue-700 transition">
                    Registrar Presença
                </a>
                <button class="close-btn px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                    Fechar
                </button>
            </div>
        `;
        
        popup.appendChild(content);
        document.body.appendChild(popup);
        
        content.querySelector('.close-btn').onclick = () => popup.remove();
        
        setTimeout(() => {
            if (popup.parentNode) {
                popup.remove();
            }
        }, 30000);
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    stop() {
        if (this.checkInterval) {
            clearInterval(this.checkInterval);
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.observerNotificationManager = new ObserverNotificationManager();
});

window.addEventListener('beforeunload', () => {
    if (window.observerNotificationManager) {
        window.observerNotificationManager.stop();
    }
});