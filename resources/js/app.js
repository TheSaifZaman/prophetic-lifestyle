import './bootstrap';

// Handle question form submission
document.addEventListener('DOMContentLoaded', function() {
    const questionForm = document.getElementById('questionForm');
    const getRoutineBtn = document.getElementById('getRoutineBtn');
    
    if (questionForm) {
        questionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const question = document.getElementById('question').value.trim();
            if (!question) return;
            
            const loading = document.getElementById('loading');
            const responseArea = document.getElementById('responseArea');
            const responseContent = document.getElementById('responseContent');
            
            loading.style.display = 'flex';
            responseArea.style.display = 'none';
            
            fetch('/ask', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ question: question })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    responseContent.innerHTML = data.response.replace(/\n/g, '<br>');
                } else {
                    responseContent.innerHTML = 'Error: ' + (data.message || 'An error occurred');
                }
                responseArea.style.display = 'block';
            })
            .catch(error => {
                console.error('Error:', error);
                responseContent.innerHTML = 'An error occurred while processing your request. Please try again.';
                responseArea.style.display = 'block';
            })
            .finally(() => {
                loading.style.display = 'none';
            });
        });
    }
    
    // Handle daily routine button click
    if (getRoutineBtn) {
        getRoutineBtn.addEventListener('click', function() {
            const loading = document.getElementById('routineLoading');
            const routineResponse = document.getElementById('routineResponse');
            const routineContent = document.getElementById('routineContent');
            
            loading.style.display = 'flex';
            routineResponse.style.display = 'none';
            
            fetch('/daily-routine', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    routineContent.innerHTML = data.routine.replace(/\n/g, '<br>');
                } else {
                    routineContent.innerHTML = 'Error: ' + (data.message || 'Failed to generate routine');
                }
                routineResponse.style.display = 'block';
            })
            .catch(error => {
                console.error('Error:', error);
                routineContent.innerHTML = 'An error occurred while generating your routine. Please try again.';
                routineResponse.style.display = 'block';
            })
            .finally(() => {
                loading.style.display = 'none';
            });
        });
    }
});
