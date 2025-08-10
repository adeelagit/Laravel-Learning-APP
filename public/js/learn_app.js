// Optional AJAX for topic loading by grade
document.getElementById('grade_id').addEventListener('change', function() {
    let gradeId = this.value;
    fetch(`/admin/topics-by-grade/${gradeId}`)
        .then(response => response.json())
        .then(data => {
            let topicSelect = document.getElementById('topic_id');
            topicSelect.innerHTML = '<option value="">Select Topic</option>';
            data.forEach(topic => {
                let option = document.createElement('option');
                option.value = topic.id;
                option.text = topic.title;
                topicSelect.appendChild(option);
            });
        });
});
