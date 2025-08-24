import {API} from "./service.js";
import {refreshTable} from "./InitTableAndPagination.js";
import {refreshTotalPage} from "./InitTableAndPagination.js";

export function FormHandler() {
    const tablePerson = document.getElementById('tablePerson');
    const title = document.getElementById('title');
    const clearBtn = document.getElementById("clear");
    const saveBtn = document.getElementById('save');

    let id = -1;

    function getFormData() {
        return {
            name: document.getElementById('name').value,
            gender: document.querySelector('input[name="gender"]:checked')?.value || "Male",
            dob: document.getElementById('dob').value
        }
    }

    function pushDataToForm(person) {
        document.getElementById('name').value = person.name || "";
        document.getElementById('dob').value = person.dob || "";
        const genderInput = document.querySelector(`input[name="gender"][value="${person.gender}"]`);
        if (genderInput) genderInput.checked = true;
    }

    tablePerson.addEventListener("click", (e) => {
        const btn = e.target.closest("button");
        if (!btn) return;

        id = btn.dataset.id;
        const action = btn.dataset.action;

        if (action === "edit") {
            axios.get(API.getPersonById(id))
                .then(res => {
                    pushDataToForm(res.data);
                    title.innerText = 'Update person';
                })
        }

        if (action === "delete") {
            if (window.confirm("Are you sure to delete this data?")) {
                axios.delete(API.delete(id))
                    .then(async () => {
                        alert("Deleted successfully!");
                        await refreshTable(); // 👈 reload lại bảng
                        await refreshTotalPage();
                    });
            }
        }
    });

    clearBtn.addEventListener('click', function () {
        pushDataToForm({name: "", gender: "Male", dob: ""});
        title.innerText = 'Add person';
        id = -1;
    });

    saveBtn.addEventListener('click', function () {
        const person = getFormData();

        if (id === -1) {
            axios.post(API.create(), person)
                .then(async (r) => {
                    alert("Add new person " + r.data + " successful");
                    await refreshTable(); // 👈 reload lại bảng
                    await refreshTotalPage();
                })
                .catch(err => {
                    alert("error when add person");
                    console.log(err);
                })
        } else {
            axios.put(API.update(id), person)
                .then(async () => {
                    alert("update person successful");
                    await refreshTable(); // 👈 reload lại bảng
                })
                .catch(err => {
                    alert("error when update person");
                    console.log(err);
                })
        }
    })
}
