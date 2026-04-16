@extends('layouts.app')

@section('content')
<div class="container-fluid contact py-5">
    <div class="container py-5">
        <div class="p-5 bg-light rounded">
            <div class="row g-4">
                <div class="col-lg-12">
                    <div class="h-100 p-4 rounded mb-4 bg-white">
                        <h4>Asisten Kuda</h4>
                        <div id="chatbox" class="bg-light p-3 rounded" style="height: 500px; display: flex; flex-direction: column; overflow-y: auto;">
                            
                        </div>
                        <div class="input-group mt-3">
                            <input type="text" id="userInput" class="form-control" placeholder="Type your message here..." aria-label="User's message">
                            <button class="btn btn-primary" type="button" onclick="sendMessage()">Send</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let sessionId = null;
    const API_URL = 'http://127.0.0.1:8000';
    const MAX_RETRIES = 3;
    const RETRY_DELAY = 1000;

    async function fetchWithRetry(url, options, retries = MAX_RETRIES) {
        options = {
            ...options,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            mode: 'cors',
            credentials: 'include'
        };

        try {
            const response = await fetch(url, options);
            console.log('Response:', response);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            return response;
        } catch (error) {
            console.error('Fetch error:', error);
            if (retries > 0) {
                await new Promise(resolve => setTimeout(resolve, RETRY_DELAY));
                return fetchWithRetry(url, options, retries - 1);
            }
            throw error;
        }
    }

    async function startSession() {
        try {
            const response = await fetchWithRetry(`${API_URL}/api/asisten-kuda/start`, {
                method: 'POST'
            });

            const data = await response.json();
            
            if (data.success && data.session_id) {
                sessionId = data.session_id;
                appendBotMessage(data.message);
            } else {
                throw new Error(data.message || 'Failed to start session');
            }
        } catch (error) {
            console.error('Error starting session:', error);
            handleError(error);
        }
    }

    async function sendMessage() {
        const userInput = document.getElementById('userInput').value.trim();
        if (!userInput) return;
        
        const submitButton = document.querySelector('button[onclick="sendMessage()"]');
        if (submitButton) submitButton.disabled = true;
        
        appendUserMessage(userInput);
        document.getElementById('userInput').value = '';

        try {
            if (!sessionId) {
                await startSession();
            }

            const response = await fetchWithRetry(`${API_URL}/api/asisten-kuda/message`, {
                method: 'POST',
                body: JSON.stringify({
                    session_id: sessionId,
                    message: userInput
                })
            });

            const data = await response.json();
            
            if (data.success) {
                const botMessage = data.asisten_kuda_response?.message || 
                                 data.message || 
                                 'Maaf, saya tidak dapat memproses pesan Anda saat ini.';
                appendBotMessage(botMessage);
            } else {
                throw new Error(data.message);
            }

        } catch (error) {
            console.error('Error sending message:', error);
            handleError(error);
        } finally {
            if (submitButton) submitButton.disabled = false;
        }
    }

    function handleError(error) {
        let message = 'Terjadi kesalahan. Silakan coba lagi.';
        
        if (error.message.includes('Unauthorized')) {
            message = 'Sesi Anda telah berakhir. Silakan login kembali.';
            setTimeout(() => {
                window.location.href = `${API_URL}/login`;
            }, 2000);
        }
        
        appendBotMessage(message);
    }

    // Event listener untuk Enter key
    document.getElementById('userInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    function appendUserMessage(message) {
        const chatbox = document.getElementById('chatbox');
        const userMessageDiv = document.createElement('div');
        userMessageDiv.classList.add('user-message', 'd-flex', 'justify-content-end', 'mb-3');
        userMessageDiv.innerHTML = `
            <div class="bubble user" style="background-color: #DEAC80; color: #fff; padding: 10px 15px; border-radius: 20px 20px 0 20px; max-width: 60%;">
                ${message}
            </div>
        `;
        chatbox.appendChild(userMessageDiv);
        chatbox.scrollTop = chatbox.scrollHeight;
    }

    function appendBotMessage(message) {
        const chatbox = document.getElementById('chatbox');
        const botMessageDiv = document.createElement('div');
        botMessageDiv.classList.add('bot-message', 'd-flex', 'align-items-start', 'mb-3');
        botMessageDiv.innerHTML = `
            <div class="d-flex justify-content-center align-items-center" style="height: 40px; margin-right: 10px;">
                <i class="bi bi-emoji-smile" style="font-size: 2rem; color: #6c757d;"></i>
            </div>
            <div class="bubble bot" style="background-color: #f1f1f1; color: #000; padding: 10px 15px; border-radius: 20px 20px 20px 0; max-width: 60%;">
                ${message}
            </div>
        `;
        chatbox.appendChild(botMessageDiv);
        chatbox.scrollTop = chatbox.scrollHeight;
    }

    // Inisialisasi saat halaman dimuat
    document.addEventListener('DOMContentLoaded', () => {
        startSession();
    });
</script>
@endsection
