// All data goes through the PHP JSON API in public/*.php.
// The student list itself lives outside the web root (see config.example.php).

export interface StudentData {
  id: string;
  personalInfo: {
    lastName: string;
    firstName: string;
    fatherName: string;
    age: string;
    phone: string;
    currentCourse: string;
    direction: string;
    programmingLevel: string;
    languageLevel: string;
    desiredCourse: string;
    hasNotebook: string;
  };
  testResult: {
    percentage: number;
    score: number;
    totalQuestions: number;
    completedAt: string;
  };
  submittedAt: string;
}

export type PersonalInfo = StudentData['personalInfo'];
export type TestResult = StudentData['testResult'];

let csrfToken: string | null = null;

// Fetch the per-session CSRF token once and reuse it
async function getCsrfToken(): Promise<string> {
  if (csrfToken) {
    return csrfToken;
  }
  const response = await fetch('/get-csrf-token.php', { credentials: 'same-origin' });
  if (!response.ok) {
    throw new Error('Failed to fetch the CSRF token');
  }
  const data = await response.json();
  csrfToken = data.token as string;
  return csrfToken;
}

async function postJson(url: string, body: unknown): Promise<Record<string, unknown>> {
  const token = await getCsrfToken();
  const response = await fetch(url, {
    method: 'POST',
    credentials: 'same-origin',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-Token': token,
    },
    body: JSON.stringify(body),
  });

  let result: Record<string, unknown> = {};
  try {
    result = await response.json();
  } catch {
    // Not JSON: the PHP server is probably not running
  }

  if (!response.ok || !result.success) {
    if (response.status === 403) {
      csrfToken = null; // The session expired; fetch a fresh token next time
    }
    throw new Error((result.error as string) || `Server error (${response.status})`);
  }

  return result;
}

// Read every registration (admin only)
export async function getStoredStudents(): Promise<StudentData[]> {
  const response = await fetch('/get-students.php', { credentials: 'same-origin', cache: 'no-store' });
  if (!response.ok) {
    throw new Error(`Failed to load the students (${response.status})`);
  }
  const data = await response.json();
  return Array.isArray(data.students) ? data.students : [];
}

// Save a new student's data. Throws when the server did not save it.
export async function saveStudentData(personalInfo: PersonalInfo, testResult: TestResult): Promise<string> {
  const result = await postJson('/save-student.php', { personalInfo, testResult });
  return result.studentId as string;
}

// Download the data as a JSON file (for the admin)
export async function downloadStudentsData(): Promise<void> {
  try {
    const students = await getStoredStudents();

    if (students.length === 0) {
      alert('Heç qanday ma\'lumot topilmadi');
      return;
    }

    const dataStr = JSON.stringify(students, null, 2);
    const dataBlob = new Blob([dataStr], { type: 'application/json' });

    const url = URL.createObjectURL(dataBlob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `students_${new Date().toISOString().split('T')[0]}.json`;

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    URL.revokeObjectURL(url);
  } catch (error) {
    console.error('Download failed:', error);
    alert('Yuklab olişda xatolik yuz berdi');
  }
}

// Delete one student (for the admin)
export async function deleteStudentData(studentId: string): Promise<void> {
  try {
    await postJson('/delete-student.php', { studentId });
  } catch (error) {
    console.error('Failed to delete the student data:', error);
    alert('Talabani öçirişda xatolik yuz berdi');
  }
}

// Admin session helpers
export async function isAdminAuthenticated(): Promise<boolean> {
  const response = await fetch('/admin-session.php', { credentials: 'same-origin', cache: 'no-store' });
  if (!response.ok) {
    return false;
  }
  const data = await response.json();
  return data.authenticated === true;
}

export async function adminLogin(username: string, password: string): Promise<void> {
  const result = await postJson('/admin-login.php', { username, password });
  // The session id changes on login, so the server sends a new token
  csrfToken = (result.token as string) || null;
}

export async function adminLogout(): Promise<void> {
  try {
    await postJson('/admin-logout.php', {});
  } finally {
    csrfToken = null;
  }
}
