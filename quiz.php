<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Test - Career Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <!-- Header -->
                <div class="mb-4">
                    <a href="index.php" class="btn btn-outline-secondary btn-sm mb-3">
                        ← Back to Home
                    </a>
                    <h2 class="fw-bold text-dark">Career Assessment Test</h2>
                    <div class="progress mt-3" style="height: 8px;">
                        <div id="progressBar" class="progress-bar bg-primary" role="progressbar" style="width: 0%"></div>
                    </div>
                    <small class="text-muted mt-2 d-block">
                        Question <span id="currentQuestion">1</span> of <span id="totalQuestions">0</span>
                    </small>
                </div>

                <!-- Question Card -->
                <div class="card shadow-lg border-0 mb-4">
                    <div class="card-body p-5">
                        <div id="questionContainer">
                            <div class="text-center py-5">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-3 text-muted">Loading questions...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Answer Options -->
                <div id="answerOptions" class="d-none">
                    <div class="card shadow border-0">
                        <div class="card-body p-4">
                            <h5 class="mb-4 text-center">Your Answer:</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <button class="btn btn-outline-success w-100 p-3 answer-btn" data-value="agree">
                                        <strong>Agree</strong>
                                    </button>
                                </div>
                                <div class="col-md-4">
                                    <button class="btn btn-outline-secondary w-100 p-3 answer-btn" data-value="neutral">
                                        <strong>Neutral</strong>
                                    </button>
                                </div>
                                <div class="col-md-4">
                                    <button class="btn btn-outline-danger w-100 p-3 answer-btn" data-value="disagree">
                                        <strong>Disagree</strong>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div id="navButtons" class="d-none mt-4 d-flex justify-content-between">
                    <button id="prevBtn" class="btn btn-outline-secondary" disabled>Previous</button>
                    <button id="nextBtn" class="btn btn-primary" disabled>Next Question</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
