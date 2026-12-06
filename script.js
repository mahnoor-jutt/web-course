// Student table search functionality

const searchInput = document.getElementById("searchInput");
const studentTable = document.getElementById("studentTable");

searchInput.addEventListener("input", function () {

    const searchValue = searchInput.value.toLowerCase();

    const rows = studentTable.querySelectorAll("tbody tr");

    rows.forEach(function (row) {

        const studentData = row.textContent.toLowerCase();

        if (studentData.includes(searchValue)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }

    });

});

// Welcome message in browser console
console.log("Student Management Dashboard is running successfully!");