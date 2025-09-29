@extends('layouts.app')

@section('title', 'Prophetic Lifestyle Guide')

@push('styles')
<style>
    .hero {
        background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
        color: white;
        border-radius: 0.75rem;
        overflow: hidden;
        position: relative;
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
    }
    
    .hero-pattern {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M54.627 0l.83.828-1.415 1.415L51.8 0h2.828zM5.373 0l-2.242 2.243L1.716.828 2.544 0h2.829zM48.97 0l-8.486 8.485L37.456 7.07 45.142 0h3.828zM11.03 0L3.17 7.86.757 5.444 7.9 0h3.13zM34.142 0l-8.485 8.485-1.414-1.414L31.313 0h2.83zM19.757 0L5.8 13.958l1.414 1.414L21.172 0h-1.415zm-4.242 0l-8.485 8.485-1.415-1.414L13.1 0h2.415zM39.9 0l-13.95 13.95 1.414 1.414L42.728 0H39.9zM24 .111L5.686 18.384l1.414 1.414L26.243.111H24z' fill='%23ffffff' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
        opacity: 0.3;
    }
    
    .card {
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    
    /* Base button styles */
    .btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30, 64, 175, 0.2);
    }
    
    .loading {
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        background: #f8fafc;
        border-radius: 0.5rem;
        margin: 1rem 0;
    }
    
    .loading-spinner {
        width: 3rem;
        height: 3rem;
        border: 3px solid #e2e8f0;
        border-top-color: #1e40af;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 1rem;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    .response-area {
        background: #f8fafc;
        border-left: 4px solid #1e40af;
        border-radius: 0.5rem;
        padding: 1.5rem;
        margin-top: 1.5rem;
    }
    
    .response-area h3 {
        color: #1e40af;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    
    .question-input {
        width: 100%;
        min-height: 150px;
        padding: 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        font-family: inherit;
        font-size: 1rem;
        line-height: 1.5;
        transition: all 0.2s;
    }
    
    .question-input:focus {
        outline: none;
        border-color: #93c5fd;
        box-shadow: 0 0 0 3px rgba(147, 197, 253, 0.5);
    }
    
    @media (max-width: 768px) {
        .hero {
            border-radius: 0;
            margin-left: -1rem;
            margin-right: -1rem;
        }
        
        .container {
            padding: 0 1rem;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero mb-12 py-12 px-6 md:px-12">
    <div class="hero-pattern"></div>
    <div class="container mx-auto hero-content">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-3xl md:text-4xl font-bold mb-4">Prophetic Lifestyle Guide</h1>
            <p class="text-xl text-blue-100 mb-8">Discover the beautiful teachings and lifestyle of Prophet Muhammad (PBUH) through authentic Islamic guidance.</p>
        </div>
    </div>
</section>

<div class="container mx-auto px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Ask a Question Card -->
        <div class="card bg-white rounded-xl shadow-md overflow-hidden mb-8">
            <div class="p-6 md:p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Ask a Question</h2>
                <p class="text-gray-600 mb-6">Ask any question about the Prophet's (PBUH) lifestyle, teachings, or guidance on daily life matters.</p>
                
                <form id="questionForm">
                    @csrf
                    <div class="mb-4">
                        <textarea 
                            id="question" 
                            name="question" 
                            class="question-input w-full" 
                            rows="5" 
                            placeholder="e.g., How did the Prophet (PBUH) spend his mornings? What was his daily routine?"
                            required
                        ></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary">
                            <span>Ask Question</span>
                            <svg class="w-5 h-5 ml-2 -mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
                
                <div class="loading" id="loading">
                    <div class="loading-spinner"></div>
                    <p class="text-gray-600 mt-3">Seeking guidance from the Prophetic teachings...</p>
                </div>
                
                <div id="responseArea" class="response-area" style="display: none;">
                    <h3 class="text-xl font-semibold mb-3">Answer:</h3>
                    <div id="responseContent" class="prose max-w-none"></div>
                </div>
            </div>
        </div>
        
        <!-- Daily Routine Card -->
        <div class="card bg-white rounded-xl shadow-md overflow-hidden">
            <div class="p-6 md:p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Daily Routine Based on Sunnah</h2>
                <p class="text-gray-600 mb-6">Get a personalized daily routine based on the Sunnah of Prophet Muhammad (PBUH). Learn how to structure your day according to Islamic teachings.</p>
                
                <button id="getRoutineBtn" class="btn-primary">
                    <span>Generate Daily Routine</span>
                    <svg class="w-5 h-5 ml-2 -mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </button>
                
                <div class="loading" id="routineLoading">
                    <div class="loading-spinner"></div>
                    <p class="text-gray-600 mt-3">Generating your Prophetic daily routine...</p>
                </div>
                
                <div id="routineResponse" class="response-area mt-6" style="display: none;">
                    <h3 class="text-xl font-semibold mb-3">Your Prophetic Daily Routine:</h3>
                    <div id="routineContent" class="prose max-w-none"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- About Section -->
<section id="about" class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">About Prophetic Lifestyle</h2>
            <div class="prose text-gray-600 text-lg max-w-3xl mx-auto">
                <p>Our mission is to make the authentic teachings of Prophet Muhammad (PBUH) accessible to everyone. We provide guidance based on the Quran and authentic Hadith to help you incorporate the Prophetic way of life into your daily routine.</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Contact Us</h2>
            <div class="bg-white rounded-xl shadow-md p-8">
                <form id="contactForm" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Your Name</label>
                            <input type="text" id="name" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input type="email" id="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Your Message</label>
                        <textarea id="message" name="message" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary">
                            <span>Send Message</span>
                            <svg class="w-5 h-5 ml-2 -mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
    
    <script>
        // Contact Form Submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = e.target;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Sending...
            `;
            
            // Get form data
            const formData = new FormData(form);
            const formObject = {};
            formData.forEach((value, key) => {
                formObject[key] = value;
            });
            
            // Send request
            fetch('{{ route('contact.submit') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(formObject)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    alert('Thank you for your message! We will get back to you soon.');
                    form.reset();
                } else {
                    // Show validation errors
                    let errorMessage = 'Please fix the following errors:\n';
                    if (data.errors) {
                        Object.values(data.errors).forEach(errors => {
                            errors.forEach(error => {
                                errorMessage += `- ${error}\n`;
                            });
                        });
                    } else {
                        errorMessage = data.message || 'An error occurred. Please try again.';
                    }
                    alert(errorMessage);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while sending your message. Please try again later.');
            })
            .finally(() => {
                // Reset button state
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            });
        });
        
        // Question Form Submission
        document.getElementById('questionForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const question = document.getElementById('question').value.trim();
            if (!question) return;
            
            const loading = document.getElementById('loading');
            const responseArea = document.getElementById('responseArea');
            const responseContent = document.getElementById('responseContent');
            
            loading.style.display = 'block';
            responseArea.style.display = 'none';
            
            fetch('{{ route('ask') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ question: question })
            })
            .then(response => response.json())
            .then(data => {
                responseContent.innerHTML = data.response.replace(/\n/g, '<br>');
                responseArea.style.display = 'block';
                loading.style.display = 'none';
            })
            .catch(error => {
                console.error('Error:', error);
                responseContent.innerHTML = 'An error occurred while processing your request. Please try again.';
                responseArea.style.display = 'block';
                loading.style.display = 'none';
            });
        });
        
        document.getElementById('getRoutineBtn').addEventListener('click', function() {
            const loading = document.getElementById('routineLoading');
            const routineResponse = document.getElementById('routineResponse');
            const routineContent = document.getElementById('routineContent');
            
            loading.style.display = 'block';
            routineResponse.style.display = 'none';
            
            fetch('{{ route('daily.routine') }}')
                .then(response => response.json())
                .then(data => {
                    routineContent.innerHTML = data.routine.replace(/\n/g, '<br>');
                    routineResponse.style.display = 'block';
                    loading.style.display = 'none';
                })
                .catch(error => {
                    console.error('Error:', error);
                    routineContent.innerHTML = 'An error occurred while generating your daily routine. Please try again.';
                    routineResponse.style.display = 'block';
                    loading.style.display = 'none';
                });
        });
    </script>
@endsection
