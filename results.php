<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Results - Career Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Header -->
                <div class="mb-4">
                    <a href="index.php" class="btn btn-outline-secondary btn-sm mb-3">
                        ← Back to Home
                    </a>
                    <h2 class="fw-bold text-dark">Your Career Recommendations</h2>
                    <p class="text-muted">Based on your assessment results</p>
                </div>

                <!-- Results Container -->
                <div id="resultsContainer">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3 text-muted">Calculating your results...</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="text-center mt-5">
                    <a href="quiz.php" class="btn btn-outline-primary me-2">Retake Test</a>
                    <a href="career.php" class="btn btn-primary">Browse All Careers</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
    <script>
        // Load results when page loads
        window.addEventListener('DOMContentLoaded', function() {
            loadResults();
        });
    </script>
</body>
</html>
