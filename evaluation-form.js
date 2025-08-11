const questions = [
    {
        id: 'q1',
        text: 'How would you rate the overall teaching quality of this lecturer?',
        options: ['Excellent', 'Good', 'Average', 'Poor', 'Very Poor']
    },
    {
        id: 'q2',
        text: 'How clearly does the lecturer explain concepts?',
        options: ['Very Clear', 'Clear', 'Somewhat Clear', 'Unclear', 'Very Unclear']
    },
    {
        id: 'q3',
        text: 'How would you rate the lecturer\'s knowledge of the subject?',
        options: ['Excellent', 'Good', 'Average', 'Poor', 'Very Poor']
    },
    {
        id: 'q4',
        text: 'How well does the lecturer engage with students?',
        options: ['Very Well', 'Well', 'Adequately', 'Poorly', 'Very Poorly']
    },
    {
        id: 'q5',
        text: 'How would you rate the lecturer\'s teaching methods?',
        options: ['Excellent', 'Good', 'Average', 'Poor', 'Very Poor']
    }
];

document.addEventListener('DOMContentLoaded', function() {
    const evaluationData = JSON.parse(localStorage.getItem('currentEvaluation') || '{}');
    
    if (!evaluationData.lecturerId) {
        showToast('No evaluation data found', 'error');
        navigateTo('evaluation.php');
        return;
    }
    
    // Update page information
    document.getElementById('lecturerInfo').textContent = `${evaluationData.lecturerId} - ${evaluationData.lecturerName}`;
    document.getElementById('evaluationTitle').textContent = `Evaluate: ${evaluationData.lecturerId} - ${evaluationData.lecturerName}`;
    document.getElementById('academicInfo').textContent = `${evaluationData.academicYear} - ${evaluationData.semester} Semester`;
    
    // Generate questions
    generateQuestions();
    
    // Handle form submission
    const form = document.getElementById('evaluationForm');
    if (form) {
        form.addEventListener('submit', handleEvaluationSubmit);
    }
});

function generateQuestions() {
    const container = document.getElementById('questionsContainer');
    
    questions.forEach((question, index) => {
        const questionDiv = document.createElement('div');
        questionDiv.className = 'form-group animate-fade-in';
        questionDiv.style.animationDelay = `${index * 0.1}s`;
        
        const questionTitle = document.createElement('h3');
        questionTitle.className = 'text-lg font-medium mb-4';
        questionTitle.textContent = question.text;
        
        const radioGroup = document.createElement('div');
        radioGroup.className = 'radio-group';
        
        question.options.forEach(option => {
            const radioItem = document.createElement('div');
            radioItem.className = 'radio-item hover-scale';
            
            const radio = document.createElement('input');
            radio.type = 'radio';
            radio.name = question.id;
            radio.value = option;
            radio.id = `${question.id}-${option}`;
            radio.required = true;
            
            const label = document.createElement('label');
            label.htmlFor = `${question.id}-${option}`;
            label.textContent = option;
            
            radioItem.appendChild(radio);
            radioItem.appendChild(label);
            radioGroup.appendChild(radioItem);
        });
        
        questionDiv.appendChild(questionTitle);
        questionDiv.appendChild(radioGroup);
        container.appendChild(questionDiv);
    });
}

async function handleEvaluationSubmit(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const answers = {};
    
    // Collect answers
    questions.forEach(question => {
        const answer = formData.get(question.id);
        if (answer) {
            answers[question.id] = answer;
        }
    });
    
    // Check if all questions are answered
    const unansweredQuestions = questions.filter(q => !answers[q.id]);
    if (unansweredQuestions.length > 0) {
        showToast('Please answer all questions before submitting', 'error');
        return;
    }
    
    const comments = formData.get('comments') || '';
    const evaluationData = JSON.parse(localStorage.getItem('currentEvaluation'));
    
    // Check if evaluation already exists
    try {
        const evalResponse = await fetch(`check-evaluation.php?lecturerId=${encodeURIComponent(evaluationData.lecturerId)}&academicYear=${encodeURIComponent(evaluationData.academicYear)}&semester=${encodeURIComponent(evaluationData.semester)}`);
        const evalResult = await evalResponse.json();
        
        if (evalResult.evaluated) {
            showToast('You have already evaluated this lecturer for this academic year and semester', 'error');
            setTimeout(() => {
                navigateTo(`evaluation.php?academicYear=${encodeURIComponent(evaluationData.academicYear)}&semester=${encodeURIComponent(evaluationData.semester)}`);
            }, 1500);
            return;
        }
        
        // Store academic year and semester for redirect
        localStorage.setItem('lastSelection', JSON.stringify({
            academicYear: evaluationData.academicYear,
            semester: evaluationData.semester
        }));
        
        // Prepare evaluation data for API
        const evaluation = {
            lecturerId: evaluationData.lecturerId,
            academicYear: evaluationData.academicYear,
            semester: evaluationData.semester,
            answers,
            comments
        };
        
        const response = await fetch('submit-evaluation.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(evaluation)
        });
        const result = await response.json();
        
        if (result.success) {
            localStorage.removeItem('currentEvaluation');
            showToast('Evaluation submitted successfully!');
            setTimeout(() => {
                navigateTo(`evaluation.php?academicYear=${encodeURIComponent(evaluationData.academicYear)}&semester=${encodeURIComponent(evaluationData.semester)}`);
            }, 1500);
        } else {
            showToast(result.message || 'Failed to submit evaluation', 'error');
        }
    } catch (error) {
        showToast('Error submitting evaluation', 'error');
    }
}