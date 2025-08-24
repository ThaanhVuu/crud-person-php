// InitTableAndPagination.js
import { API } from "./service.js";

let totalPage = 1;
let currentPage = 1;
let limitSetting = 10;

let getAllPersons, renderTablePersons, renderPageNumber, renderCurrentPage;

export function InitTableAndPagination() {
    const tablePerson = document.getElementById('tablePerson');
    const pagination = document.getElementById('pagin');
    const rangeInput = document.getElementById('limit');
    const rangeOutput = document.getElementById('rangeValue');

    getAllPersons = async function(limit, page) {
        try {
            const response = await axios.get(API.list(limit, page));
            return response.data;
        } catch (error) {
            console.error(error);
            return [];
        }
    };

    renderTablePersons = function(persons = [], limitToCaculateSTT, pageToCaculateSTT) {
        let rows = '';
        let stt = (pageToCaculateSTT - 1) * limitToCaculateSTT + 1;
        persons.forEach((person) => {
            rows += `
        <tr>
          <td>${stt++}</td>
          <td>${person.name}</td>
          <td>${person.gender}</td>
          <td>${person.dob}</td>
          <td>
            <button class="btn btn-primary btn-sm" data-id="${person.id}" data-action="edit">Edit</button>
            <button class="btn btn-danger btn-sm" data-id="${person.id}" data-action="delete">Delete</button>
          </td>
        </tr>
      `;
        });
        tablePerson.innerHTML = rows;
    };

    renderPageNumber = function(totalPage, currentPage) {
        pagination.innerHTML = '';
        const makeLi = (label, page, disabled = false, active = false) => `
      <li class="page-item ${disabled ? 'disabled' : ''} ${active ? 'active' : ''}">
        <a href="#" class="page-link" data-page="${page}">${label}</a>
      </li>
    `;
        pagination.insertAdjacentHTML('beforeend', makeLi('Previous', currentPage - 1, currentPage === 1));
        for (let i = 1; i <= totalPage; i++) {
            pagination.insertAdjacentHTML('beforeend', makeLi(String(i), i, false, i === currentPage));
        }
        pagination.insertAdjacentHTML('beforeend', makeLi('Next', currentPage + 1, currentPage === totalPage));
    };

    renderCurrentPage = async function() {
        const persons = await getAllPersons(limitSetting, currentPage);
        renderTablePersons(persons, limitSetting, currentPage);
        renderPageNumber(totalPage, currentPage);
    };

    pagination.addEventListener('click', async (e) => {
        const link = e.target.closest('a.page-link');
        if (!link) return;
        e.preventDefault();
        const li = link.closest('.page-item');
        if (li.classList.contains('disabled') || li.classList.contains('active')) return;
        currentPage = Number(link.dataset.page);
        await renderCurrentPage();
    });

    async function init() {
        totalPage = await countPage(limitSetting);
        await renderCurrentPage();
    }

    rangeOutput.textContent = rangeInput.value;
    rangeInput.addEventListener('input', function () {
        rangeOutput.textContent = this.value;
        limitSetting = this.value;
        init().catch(err => console.error(err));
    });

    init().catch(err => console.error(err));
}

// Export
export async function refreshTable() {
    await renderCurrentPage();
}

export async function refreshTotalPage() {
    totalPage = await countPage(limitSetting); // tính lại tổng số trang
    renderPageNumber(totalPage, currentPage);  // render lại pagination
}

async function countPage(limit) {
    try {
        const response = await axios.get(API.count(limit));
        console.log("ERROR: ", response.data);
        return response.data;
    } catch (error) {
        console.error(error);
        return 1;
    }
}