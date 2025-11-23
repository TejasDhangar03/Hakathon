<!DOCTYPE html>
<html lang="en">
<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: login.html');
    exit;
}

// Regenerate the session ID
session_regenerate_id();

// Set a secure cookie
$secure_cookie = true;
$httponly = true;
$cookie_params = session_get_cookie_params();
setcookie(
    session_name(),
    session_id(),
    time() + 3600, // expires in 1 hour
    $cookie_params['path'],
    $cookie_params['domain'],
    $secure_cookie,
    $httponly
);
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .profile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="profile-header">
            <h1 class="mt-4">Profile</h1>
            <a class="btn btn-danger" href="logout.php" id="signout">Sign Out</a>
        </div>

        <div id="profile-container" class="mt-4">
            <!-- Profile data will be loaded here -->
        </div>
    </div>

    <script>
        function loadProfile() {
            const xhr = new XMLHttpRequest();
            const container = document.getElementById('profile-container');
            container.innerHTML = '<p>Loading...</p>';

            xhr.open('GET', 'get_profile.php', true);

            xhr.onload = function() {
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const data = JSON.parse(xhr.responseText);

                        if (data.error) {
                            container.innerHTML = `<p>${data.error}</p>`;
                            return;
                        }

                        const yearGroups = {};
                        data.classes.forEach(c => {
                            if (!yearGroups[c.year]) {
                                yearGroups[c.year] = {
                                    theory: [],
                                    practical: []
                                };
                            }
                            if (c.theory) {
                                yearGroups[c.year].theory.push({
                                    subject: c.subject,
                                    subject_id: c.subject_id
                                });
                            }
                            if (c.practical) {
                                yearGroups[c.year].practical.push({
                                    subject: c.subject,
                                    subject_id: c.subject_id
                                });
                            }
                        });

                        // Sort the years in chronological order
                        const sortedYears = Object.keys(yearGroups).sort((a, b) => {
                            // Convert the year strings to numbers for proper numerical comparison
                            const yearA = parseInt(a, 10);
                            const yearB = parseInt(b, 10);
                            return yearA - yearB;
                        });

                        container.innerHTML = `
                    <div class="card">
                        <div class="card-body">
                            <h3>Hello, ${data.name}</h3>
                        </div>
                    </div>
                    
                    ${sortedYears.map(year => `
                        <div class="card mt-3 year-group">
                            <div class="card-body mb-1">
                                <h4 class="mt-3 display-5">Year: ${year}</h4>
                                ${yearGroups[year].theory.length ? `
                                    <h5 class='display-5 fs-3'>Theory Subjects</h5>
                                    ${yearGroups[year].theory.map(subject => `
                                        <button class="btn btn-primary" type="button" onclick="selectSubject('${subject.subject_id}', 'theory')">${subject.subject}</button><br>
                                        <button class="btn btn-outline-dark mt-2 mb-2" type="button" onclick="viewMarks('${subject.subject_id}', 'theory')">View Marks</button><br>

                                        `).join('')}
                                        ` : ''}
                                        ${yearGroups[year].practical.length ? `
                                        <h5 class='display-5 mt-2 fs-3'>Practical Subjects</h5>
                                        ${yearGroups[year].practical.map(subject => `
                                        <button class="btn btn-success" type="button" onclick="selectSubject('${subject.subject_id}', 'practical')">${subject.subject}</button><br>
                                        <button class="btn btn-outline-dark mt-2 mb-2" type="button" onclick="viewMarks('${subject.subject_id}', 'practical')">View Marks</button><br>

                                    `).join('')}
                                ` : ''}
                            </div>
                        </div>
                    `).join('')}
                `;
                    } catch (e) {
                        console.error('Error parsing JSON:', e);
                        container.innerHTML = '<p>Error loading profile data.</p>';
                    }
                } else {
                    console.error('HTTP Error:', xhr.status, xhr.statusText);
                    container.innerHTML = '<p>Error loading profile data.</p>';
                }
            };

            xhr.onerror = function() {
                console.error('Request failed');
                container.innerHTML = '<p>Error loading profile data.</p>';
            };

            xhr.send();
        }

        function selectSubject(subjectId, subjectType) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'subject_selection.php';

            const subjectIdInput = document.createElement('input');
            subjectIdInput.type = 'hidden';
            subjectIdInput.name = 'subject_id';
            subjectIdInput.value = subjectId;

            const subjectTypeInput = document.createElement('input');
            subjectTypeInput.type = 'hidden';
            subjectTypeInput.name = 'subject_type';
            subjectTypeInput.value = subjectType;

            form.appendChild(subjectIdInput);
            form.appendChild(subjectTypeInput);

            document.body.appendChild(form);
            form.submit();
        }

        function viewMarks(subjectId, subjectType) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'student_view.php';

            const subjectIdInput = document.createElement('input');
            subjectIdInput.type = 'hidden';
            subjectIdInput.name = 'subject_id';
            subjectIdInput.value = subjectId;

            const subjectTypeInput = document.createElement('input');
            subjectTypeInput.type = 'hidden';
            subjectTypeInput.name = 'subject_type';
            subjectTypeInput.value = subjectType;

            form.appendChild(subjectIdInput);
            form.appendChild(subjectTypeInput);

            document.body.appendChild(form);
            form.submit();
        }

        window.onload = loadProfile;
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>

</html>