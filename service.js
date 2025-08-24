// api.js
const API_BASE = "http://localhost/php/api.php?path=persons";

export const API = {
    // GET /persons?page=&limit=
    list: (limit, page) => `${API_BASE}&page=${page}&limit=${limit}`,

    // GET /persons/{id}
    getPersonById: (id) => `${API_BASE}/${id}`,

    // POST /persons
    create: () => API_BASE,

    // PUT /persons/{id}
    update: (id) => `${API_BASE}/${id}`,

    // DELETE /persons/{id}
    delete: (id) => `${API_BASE}/${id}`,

    //GET persons/count&limit=10
    count: (limit) => `${API_BASE}/count&limit=${limit}`
};
