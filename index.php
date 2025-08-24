<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
<div class="container min-vh-100 d-flex flex-column align-items-center justify-content-center">
    <div class="d-flex gap-4">
        <form class="d-flex flex-column gap-3" id="form">
            <h4 id="title">Add person</h4>
            <div class="input-group">
                <label class="input-group-text" for="name">Name</label>
                <input class="form-control" placeholder="Username" id="name">
            </div>

            <div class="d-flex gap-3">
                <div class="form-check form-check-inline">
                    <input id="genderMale" name="gender" type="radio" class="form-check-input" value="Male" checked>
                    <label class="form-check-label" for="genderMale">Male</label>
                </div>

                <div class="form-check form-check-inline">
                    <input id="genderFemale" name="gender" type="radio" class="form-check-input" value="Female">
                    <label class="form-check-label" for="genderFemale">Female</label>
                </div>
            </div>

            <div class="input-group">
                <label class="input-group-text" for="dob">Date of birth</label>
                <input class="form-control" type="date" id="dob">

            </div>

            <div>
                <button id="save" type="button" class="btn btn-success">Save</button>
                <button id="clear" type="button" class="btn btn-warning">Clear</button>
            </div>

            <div class="input-group">
                <label class="form-label" for="limit">Limit row on page: </label>
                <input id="limit" type="range" class="form-range" min="5" max="100" step="5" value="5">
                <output for="limit" id="rangeValue" aria-hidden="true"></output>
            </div>
        </form>
        <div class="d-flex flex-column justify-content-start align-items-center gap-3">
            <div class="d-flex flex-column" style="height: 500px; overflow-y: auto">
                <table class="table table-striped">
                    <thead class="table-light sticky-top">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Date of birth</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody id="tablePerson">

                    </tbody>
                </table>
            </div>
            <nav>
                <ul class="pagination" id="pagin">

                </ul>
            </nav>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script type="module" src="index.js"></script>
</body>
</html>
