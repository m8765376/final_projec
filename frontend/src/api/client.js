import axios from 'axios';

const API_BASE = '/api';

const client = axios.create({
  baseURL: API_BASE,
  headers: { 'Content-Type': 'application/json' },
});

// Add auth token to requests
client.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

// Handle auth errors
client.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('token');
      localStorage.removeItem('user');
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);

// Auth API
export const authAPI = {
  login: (data) => client.post('/auth/login', data),
  me: () => client.get('/auth/me'),
  changePassword: (data) => client.put('/auth/change-password', data),
};

// Schools API
export const schoolsAPI = {
  list: () => client.get('/schools'),
  get: (id) => client.get(`/schools/${id}`),
  create: (data) => client.post('/schools', data),
  update: (id, data) => client.put(`/schools/${id}`, data),
  delete: (id) => client.delete(`/schools/${id}`),
};

// Users API
export const usersAPI = {
  list: (params) => client.get('/users', { params }),
  create: (data) => client.post('/users', data),
  update: (id, data) => client.put(`/users/${id}`, data),
  delete: (id) => client.delete(`/users/${id}`),
};

// Students API
export const studentsAPI = {
  list: (params) => client.get('/students', { params }),
  get: (id) => client.get(`/students/${id}`),
  create: (data) => client.post('/students', data),
  update: (id, data) => client.put(`/students/${id}`, data),
  delete: (id) => client.delete(`/students/${id}`),
};

// Classes API
export const classesAPI = {
  list: (params) => client.get('/classes', { params }),
  get: (id) => client.get(`/classes/${id}`),
  create: (data) => client.post('/classes', data),
  update: (id, data) => client.put(`/classes/${id}`, data),
  delete: (id) => client.delete(`/classes/${id}`),
};

// Subjects API
export const subjectsAPI = {
  list: (params) => client.get('/subjects', { params }),
  create: (data) => client.post('/subjects', data),
  update: (id, data) => client.put(`/subjects/${id}`, data),
  delete: (id) => client.delete(`/subjects/${id}`),
};

// Grades API
export const gradesAPI = {
  list: (params) => client.get('/grades', { params }),
  create: (data) => client.post('/grades', data),
  bulkCreate: (data) => client.post('/grades/bulk', data),
  update: (id, data) => client.put(`/grades/${id}`, data),
  delete: (id) => client.delete(`/grades/${id}`),
};

// Attendance API
export const attendanceAPI = {
  list: (params) => client.get('/attendance', { params }),
  record: (data) => client.post('/attendance', data),
  bulkRecord: (data) => client.post('/attendance/bulk', data),
};

// Announcements API
export const announcementsAPI = {
  list: (params) => client.get('/announcements', { params }),
  create: (data) => client.post('/announcements', data),
  update: (id, data) => client.put(`/announcements/${id}`, data),
  delete: (id) => client.delete(`/announcements/${id}`),
};

// Dashboard API
export const dashboardAPI = {
  stats: () => client.get('/dashboard/stats'),
};

export default client;
