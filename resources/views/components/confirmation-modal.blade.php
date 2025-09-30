<!-- Confirmation Modal Component -->
<div id="confirmationModal" class="fixed inset-0 z-50 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        <!-- Modal panel -->
        <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6 animate-modal-enter">
            <div class="sm:flex sm:items-start">
                <!-- Icon -->
                <div id="modal-icon" class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>

                <!-- Content -->
                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                        Konfirmasi
                    </h3>
                    <div class="mt-2">
                        <p class="text-sm text-gray-500" id="modal-message">
                            Apakah Anda yakin ingin melanjutkan?
                        </p>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                <button type="button" id="confirmBtn" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                    Ya, Hapus
                </button>
                <button type="button" id="cancelBtn" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 sm:mt-0 sm:w-auto sm:text-sm transition-colors">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Global confirmation modal functionality
window.showConfirmation = function(message, title = 'Konfirmasi', confirmText = 'Ya', cancelText = 'Batal', type = 'danger') {
    return new Promise((resolve) => {
        const modal = document.getElementById('confirmationModal');
        const modalTitle = document.getElementById('modal-title');
        const modalMessage = document.getElementById('modal-message');
        const confirmBtn = document.getElementById('confirmBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const modalIcon = document.getElementById('modal-icon');

        // Set content
        modalTitle.textContent = title;
        modalMessage.textContent = message;
        confirmBtn.textContent = confirmText;
        cancelBtn.textContent = cancelText;

        // Set icon and colors based on type
        let iconHTML = '';
        let iconBgClass = '';
        let iconTextClass = '';
        let btnBgClass = '';
        let btnHoverClass = '';
        let btnRingClass = '';

        switch(type) {
            case 'danger':
                iconHTML = `<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>`;
                iconBgClass = 'bg-red-100';
                iconTextClass = 'text-red-600';
                btnBgClass = 'bg-red-600';
                btnHoverClass = 'hover:bg-red-700';
                btnRingClass = 'focus:ring-red-500';
                break;
            case 'warning':
                iconHTML = `<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>`;
                iconBgClass = 'bg-yellow-100';
                iconTextClass = 'text-yellow-600';
                btnBgClass = 'bg-yellow-600';
                btnHoverClass = 'hover:bg-yellow-700';
                btnRingClass = 'focus:ring-yellow-500';
                break;
            case 'info':
                iconHTML = `<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>`;
                iconBgClass = 'bg-blue-100';
                iconTextClass = 'text-blue-600';
                btnBgClass = 'bg-blue-600';
                btnHoverClass = 'hover:bg-blue-700';
                btnRingClass = 'focus:ring-blue-500';
                break;
        }

        modalIcon.className = `mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full ${iconBgClass} sm:mx-0 sm:h-10 sm:w-10`;
        modalIcon.innerHTML = iconHTML.replace('class="h-6 w-6"', `class="h-6 w-6 ${iconTextClass}"`);
        
        confirmBtn.className = `w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 ${btnBgClass} text-base font-medium text-white ${btnHoverClass} focus:outline-none focus:ring-2 focus:ring-offset-2 ${btnRingClass} sm:ml-3 sm:w-auto sm:text-sm transition-colors`;

        // Show modal with animation
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.querySelector('.bg-white').classList.add('animate-bounce-in');
        }, 10);

        // Handle confirm
        const handleConfirm = () => {
            hideModal();
            resolve(true);
        };

        // Handle cancel
        const handleCancel = () => {
            hideModal();
            resolve(false);
        };

        // Hide modal function
        const hideModal = () => {
            modal.classList.add('hidden');
            modal.querySelector('.bg-white').classList.remove('animate-bounce-in');
            confirmBtn.removeEventListener('click', handleConfirm);
            cancelBtn.removeEventListener('click', handleCancel);
            modal.removeEventListener('click', handleOutsideClick);
        };

        // Handle outside click
        const handleOutsideClick = (e) => {
            if (e.target === modal) {
                handleCancel();
            }
        };

        // Add event listeners
        confirmBtn.addEventListener('click', handleConfirm);
        cancelBtn.addEventListener('click', handleCancel);
        modal.addEventListener('click', handleOutsideClick);

        // Handle escape key
        const handleEscape = (e) => {
            if (e.key === 'Escape') {
                handleCancel();
                document.removeEventListener('keydown', handleEscape);
            }
        };
        document.addEventListener('keydown', handleEscape);
    });
};
</script>

<style>
@keyframes modal-enter {
    0% {
        opacity: 0;
        transform: scale(0.95) translateY(-10px);
    }
    100% {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

@keyframes bounce-in {
    0% {
        transform: scale(0.8) translateY(-20px);
        opacity: 0;
    }
    50% {
        transform: scale(1.05) translateY(0px);
        opacity: 1;
    }
    100% {
        transform: scale(1) translateY(0px);
        opacity: 1;
    }
}

.animate-modal-enter {
    animation: modal-enter 0.3s ease-out;
}

.animate-bounce-in {
    animation: bounce-in 0.3s ease-out;
}
</style> 