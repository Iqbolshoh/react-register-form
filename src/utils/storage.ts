// Ma'lumotlarni faqat public/students.json faylga saqlaş va öqiş
// localStorage dan foydalaniş töliq olib taşlandi

// CSRF token oliş
async function getCsrfToken(): Promise<string> {
  try {
    const response = await fetch('/get-csrf-token.php');
    if (!response.ok) {
      throw new Error('Token olişda xatolik');
    }
    const data = await response.json();
    return data.token;
  } catch (error) {
    console.error('CSRF token olişda xatolik:', error);
    // Fallback token (kunlik token)
    const today = new Date().toISOString().split('T')[0];
    return btoa(`iqbolshoh_academy_2025_${today}`);
  }
}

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

// public/students.json fayldan ma'lumotlarni öqiş
export async function getStoredStudents(): Promise<StudentData[]> {
  try {
    const response = await fetch('/students.json?' + Date.now()); // Cache busting
    if (!response.ok) {
      console.log('students.json fayli mavjud emas');
      return [];
    }
    const data = await response.json();
    return Array.isArray(data) ? data : [];
  } catch (error) {
    console.log('students.json faylini öqişda xatolik:', error);
    return [];
  }
}

// Yangi talaba ma'lumotlarini saqlaş
export async function saveStudentData(personalInfo: any, testResult: any): Promise<StudentData> {
  const studentData: StudentData = {
    id: '', // PHP tomonida yaratiladi
    personalInfo: {
      lastName: personalInfo.lastName,
      firstName: personalInfo.firstName,
      fatherName: personalInfo.fatherName,
      age: personalInfo.age,
      phone: personalInfo.phone,
      currentCourse: personalInfo.currentCourse,
      direction: personalInfo.direction,
      programmingLevel: personalInfo.programmingLevel,
      languageLevel: personalInfo.languageLevel,
      desiredCourse: personalInfo.desiredCourse,
      hasNotebook: personalInfo.hasNotebook,
    },
    testResult: {
      percentage: testResult.percentage || 0,
      score: testResult.score || 0,
      totalQuestions: testResult.totalQuestions || 0,
      completedAt: testResult.completedAt,
    },
    submittedAt: '', // PHP tomonida yaratiladi
  };

  try {
    // CSRF token oliş
    const csrfToken = await getCsrfToken();
    
    // PHP API orqali saqlaş
    const response = await fetch('/save-student.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': csrfToken,
      },
      body: JSON.stringify({
        personalInfo: studentData.personalInfo,
        testResult: studentData.testResult,
      }),
    });
    
    if (!response.ok) {
      throw new Error('Server xatosi');
    }
    
    const result = await response.json();
    
    if (!result.success) {
      throw new Error(result.error || 'Ma\'lumotlarni saqlaşda xatolik');
    }
    
    // ID ni yangilaş
    studentData.id = result.studentId;
    studentData.submittedAt = new Date().toISOString();
    
    console.log('Ma\'lumotlar muvaffaqiyatli saqlandi');
  } catch (error) {
    console.error('Ma\'lumotlarni saqlaşda xatolik:', error);
    
    // Fallback: Browser da faylni yuklab oliş
    const dataBlob = new Blob([JSON.stringify(studentData, null, 2)], { type: 'application/json' });
    const url = URL.createObjectURL(dataBlob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `student_backup_${Date.now()}.json`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
    
    console.log('Ma\'lumotlar backup fayl sifatida yuklab olindi');
  }

  return studentData;
}

// Ma'lumotlarni JSON fayl sifatida yuklab oliş (admin uçun)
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
    
    console.log('Ma\'lumotlar yuklab olindi');
  } catch (error) {
    console.error('Yuklab olişda xatolik:', error);
    alert('Yuklab olişda xatolik yuz berdi');
  }
}

// Bitta talabani öçiriş (admin uçun)
export async function deleteStudentData(studentId: string): Promise<void> {
  try {
    // CSRF token oliş
    const csrfToken = await getCsrfToken();
    
    // PHP API orqali öçiriş
    const response = await fetch('/delete-student.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': csrfToken,
      },
      body: JSON.stringify({ studentId }),
    });
    
    if (!response.ok) {
      throw new Error('Server xatosi');
    }
    
    const result = await response.json();
    
    if (!result.success) {
      throw new Error(result.error || 'Talabani öçirişda xatolik');
    }
    
    console.log('Talaba ma\'lumotlari öçirildi');
  } catch (error) {
    console.error('Talaba ma\'lumotlarini öçirişda xatolik:', error);
    alert('Talabani öçirişda xatolik yuz berdi');
  }
}