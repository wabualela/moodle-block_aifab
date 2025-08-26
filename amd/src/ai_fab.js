// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * TODO describe module ai_fab
 *
 * @module     block_aifab/ai_fab
 * @copyright  2025 Wail Abualela <wailabualela@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define([], function () {

    const s = {
        toggleBtn: '#ai_fab_toggle',
        closeBtn: '#ai_closeChat',
        chatBox: '#ai_chatBox',
        chatInput: '#ai_chatInput',
        chatMessages: '#ai_chatMessages'
    };

    function openChat(toggleBtnEl, chatBoxEl, chatInputEl) {
        chatBoxEl.classList.add('is-open');
        toggleBtnEl.setAttribute('aria-expanded', 'true');
        chatBoxEl.setAttribute('aria-hidden', 'false');
        setTimeout(() => chatInputEl && chatInputEl.focus(), 0);
    }

    function closeChat(toggleBtnEl, chatBoxEl) {
        chatBoxEl.classList.remove('is-open');
        toggleBtnEl.setAttribute('aria-expanded', 'false');
        chatBoxEl.setAttribute('aria-hidden', 'true');
    }

    function toggleChat(toggleBtnEl, chatBoxEl, chatInputEl) {
        if (chatBoxEl.classList.contains('is-open')) {
            closeChat(toggleBtnEl, chatBoxEl);
        } else {
            openChat(toggleBtnEl, chatBoxEl, chatInputEl);
        }
    }

    function bindHandlers() {
        const toggleBtn = document.querySelector(s.toggleBtn);
        const closeBtn = document.querySelector(s.closeBtn);
        const chatBox = document.querySelector(s.chatBox);
        const chatInput = document.querySelector(s.chatInput);
        const chatMessages = document.querySelector(s.chatMessages);

        if (!toggleBtn || !chatBox) return;

        toggleBtn.addEventListener('click', () => toggleChat(toggleBtn, chatBox, chatInput));
        toggleBtn.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggleChat(toggleBtn, chatBox, chatInput); }
        });

        if (closeBtn) closeBtn.addEventListener('click', () => closeChat(toggleBtn, chatBox));

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeChat(toggleBtn, chatBox);
        });

        if (chatInput && chatMessages) {
            chatInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    const text = chatInput.value.trim();
                    if (!text) return;

                    const userMsg = document.createElement('div');
                    userMsg.className = 'chat-message';
                    userMsg.innerText = text;
                    chatMessages.appendChild(userMsg);

                    const aiMsg = document.createElement('div');
                    aiMsg.className = 'chat-message ai';
                    aiMsg.innerText = '🤖 شكراً! هذه رسالة افتراضية—اربطني بواجهة خلفية لاحقاً.';
                    chatMessages.appendChild(aiMsg);

                    chatMessages.scrollTop = chatMessages.scrollHeight;
                    chatInput.value = '';
                }
            });
        }
    }

    return {
        init: function () {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', bindHandlers);
            } else {
                bindHandlers();
            }
        }
    };
});
