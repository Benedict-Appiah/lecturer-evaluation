document.addEventListener('DOMContentLoaded', function() {
    const academicYearSelect = document.getElementById('academicYear');
    const semesterSelect = document.getElementById('semester');
    
    // Restore last selection from localStorage or URL query parameters
    const lastSelection = JSON.parse(localStorage.getItem('lastSelection') || '{}');
    const urlParams = new URLSearchParams(window.location.search);
    const urlAcademicYear = urlParams.get('academicYear');
    const urlSemester = urlParams.get('semester');
    
    if (urlAcademicYear && urlSemester) {
        academicYearSelect.value = urlAcademicYear;
        semesterSelect.value = urlSemester;
        localStorage.setItem('lastSelection', JSON.stringify({
            academicYear: urlAcademicYear,
            semester: urlSemester
        }));
        updateLecturers();
    } else if (lastSelection.academicYear && lastSelection.semester) {
        academicYearSelect.value = lastSelection.academicYear;
        semesterSelect.value = lastSelection.semester;
        updateLecturers();
    }
    
    if (academicYearSelect && semesterSelect) {
        academicYearSelect.addEventListener('change', updateLecturers);
        semesterSelect.addEventListener('change', updateLecturers);
    }
});

async function updateLecturers() {
    const academicYear = document.getElementById('academicYear').value;
    const semester = document.getElementById('semester').value;
    const selectionSummary = document.getElementById('selectionSummary');
    const selectedYear = document.getElementById('selectedYear');
    const selectedSemester = document.getElementById('selectedSemester');
    const lecturerTable = document.getElementById('lecturerTable');
    const lecturerTableBody = document.getElementById('lecturerTableBody');
    const lecturerCount = document.getElementById('lecturerCount');
    
    if (academicYear && semester) {
        // Show selection summary
        selectedYear.textContent = `Evaluation Academic Year: ${academicYear}`;
        selectedSemester.textContent = `Evaluation Semester: ${semester}`;
        selectionSummary.classList.remove('hidden');
        
        // Store selection in localStorage
        localStorage.setItem('lastSelection', JSON.stringify({
            academicYear,
            semester
        }));
        
        try {
            // Fetch lecturers from API
            const response = await fetch(`get-lecturers.php?academicYear=${encodeURIComponent(academicYear)}&semester=${encodeURIComponent(semester)}`);
            const lecturers = await response.json();
            
            if (lecturers.error) {
                showToast(lecturers.error, 'error');
                lecturerTable.classList.add('hidden');
                return;
            }
            
            if (lecturers.length > 0) {
                // Update lecturer count
                lecturerCount.textContent = `Available Lecturers (${lecturers.length})`;
                
                // Clear existing table rows
                lecturerTableBody.innerHTML = '';
                
                // Add lecturer rows
                for (const [index, lecturer] of lecturers.entries()) {
                    // Check if the user has evaluated this lecturer
                    const evalResponse = await fetch(`check-evaluation.php?lecturerId=${encodeURIComponent(lecturer.id)}&academicYear=${encodeURIComponent(academicYear)}&semester=${encodeURIComponent(semester)}`);
                    const evalResult = await evalResponse.json();
                    const isEvaluated = evalResult.evaluated || false;
                    
                    const row = document.createElement('tr');
                    row.className = 'hover:bg-gray-50 transition-colors';
                    row.innerHTML = `
                        <td class="font-medium">${lecturer.id}</td>
                        <td>${lecturer.name}</td>
                        <td class="text-right">
                            <button class="btn btn-primary hover-scale ${isEvaluated ? 'btn-evaluated' : ''}" 
                                    ${isEvaluated ? 'disabled' : ''} 
                                    onclick="${isEvaluated ? '' : `evaluateLecturer('${lecturer.id}', '${lecturer.name}', '${academicYear}', '${semester}')`}"
                                    style="animation-delay: ${index * 0.1}s;">
                                ${isEvaluated ? '<i class="fas fa-check mr-2"></i> Evaluated' : 'Evaluate'}
                            </button>
                        </td>
                    `;
                    lecturerTableBody.appendChild(row);
                }
                
                // Show table
                lecturerTable.classList.remove('hidden');
            } else {
                lecturerTable.classList.add('hidden');
                showToast('No lecturers found for this selection', 'warning');
            }
        } catch (error) {
            showToast('Failed to fetch lecturers', 'error');
            lecturerTable.classList.add('hidden');
        }
    } else {
        selectionSummary.classList.add('hidden');
        lecturerTable.classList.add('hidden');
        localStorage.removeItem('lastSelection');
    }
}

function evaluateLecturer(lecturerId, lecturerName, academicYear, semester) {
    const evaluationData = {
        lecturerId,
        lecturerName,
        academicYear,
        semester
    };
    
    localStorage.setItem('currentEvaluation', JSON.stringify(evaluationData));
    navigateTo('evaluation-form.html');
}