<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Roadmap - Career Guide</title>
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
                    <h2 class="fw-bold text-dark">Career Roadmap</h2>
                    <p class="text-muted">Select a career to view detailed information and roadmap</p>
                </div>

                <!-- Career Selection -->
                <div class="card shadow-lg border-0 mb-4">
                    <div class="card-body p-4">
                        <label for="careerSelect" class="form-label fw-bold">Choose a Career:</label>
                        <select id="careerSelect" class="form-select form-select-lg">
                            <option value="">-- Select a Career --</option>
                        </select>
                    </div>
                </div>

                <!-- Career Details -->
                <div id="careerDetails" class="d-none">
                    <div class="card shadow-lg border-0 mb-4">
                        <div class="card-body p-5">
                            <h3 id="careerName" class="fw-bold text-dark mb-4"></h3>
                            
                            <!-- Description -->
                            <div class="mb-4">
                                <h5 class="fw-bold mb-3">Description</h5>
                                <p id="careerDescription" class="text-muted"></p>
                            </div>

                            <!-- Roadmap -->
                            <div class="mb-4">
                                <h5 class="fw-bold mb-3">Career Roadmap</h5>
                                <div id="careerRoadmap" class="text-muted"></div>
                            </div>

                            <!-- Scholarship -->
                            <div>
                                <h5 class="fw-bold mb-3">Scholarship Opportunity</h5>
                                <div id="scholarshipInfo" class="border-start border-primary border-4 ps-4 py-2"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loading State -->
                <div id="loadingState" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Loading careers...</p>
                </div>

                <!-- No Career Selected -->
                <div id="noSelection" class="card shadow border-0">
                    <div class="card-body p-5 text-center text-muted">
                        <p class="mb-0">Please select a career from the dropdown above to view details.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
    <script>
        // Load careers and handle selection
        window.addEventListener('DOMContentLoaded', function() {
            loadCareers();
            
            document.getElementById('careerSelect').addEventListener('change', function() {
                const careerId = this.value;
                if (careerId) {
                    loadCareerDetails(careerId);
                } else {
                    document.getElementById('careerDetails').classList.add('d-none');
                    document.getElementById('noSelection').classList.remove('d-none');
                }
            });
        });
    </script>
</body>
</html>
