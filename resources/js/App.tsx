import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';

const pages = import.meta.glob('./pages/**/*.tsx');

createInertiaApp({
  resolve: (name) => {
    const page = pages[`./pages/${name}.tsx`];
    if (!page) {
      throw new Error(`Page not found: ${name}`);
    }
    return page();
  },

  setup({ el, App, props }) {
    createRoot(el).render(<App {...props} />);
  },
});

// / 2nd ver
// import { createRoot } from 'react-dom/client';
// import { createInertiaApp } from '@inertiajs/react';

// createInertiaApp({
//   resolve: name => import(`./pages/${name}.tsx`),
//   setup({ el, App, props }) {
//     createRoot(el).render(<App {...props} />);
//   },
// });

// / 1st ver
// import { Routes, Route } from "react-router-dom";

// // Pages
// import Welcome from "./pages/Welcome.tsx";
// import Login from "./pages/auth/Login.tsx";

// // Student Pages
// import StudentDashboard from "./pages/student/Dashboard.tsx";
// import StudentProfile from "./pages/student/Profile.tsx";
// import StudentSchedule from "./pages/student/Schedule.tsx";
// import StudentGrades from "./pages/student/Grades.tsx";
// import StudentAttendance from "./pages/student/Attendance.tsx";
// import StudentAssignments from "./pages/student/Assignments.tsx";
// import StudentPayments from "./pages/student/Payments.tsx";

// // Teacher Pages
// import TeacherDashboard from "./pages/teacher/Dashboard.tsx";
// import TeacherClasses from "./pages/teacher/Classes.tsx";
// import TeacherGrades from "./pages/teacher/Grades.tsx";
// import TeacherAttendance from "./pages/teacher/Attendance.tsx";
// import TeacherAssignments from "./pages/teacher/Assignments.tsx";
// import TeacherMaterials from "./pages/teacher/Materials.tsx";
// import TeacherMessages from "./pages/teacher/Messages.tsx";

// // Parent Pages
// import ParentDashboard from "./pages/parent/Dashboard.tsx";
// import ParentGrades from "./pages/parent/Grades.tsx";
// import ParentAttendance from "./pages/parent/Attendance.tsx";
// import ParentMessages from "./pages/parent/Messages.tsx";
// import ParentPayments from "./pages/parent/Payments.tsx";

// // Principal Pages
// import PrincipalDashboard from "./pages/principal/Dashboard.tsx";
// import PrincipalAcademic from "./pages/principal/Academic.tsx";
// import PrincipalReports from "./pages/principal/Reports.tsx";
// import PrincipalApprovals from "./pages/principal/Approvals.tsx";
// import PrincipalTeachers from "./pages/principal/Teachers.tsx";

// // Admin Pages
// import AdminDashboard from "./pages/admin/Dashboard.tsx";
// import AdminUsers from "./pages/admin/Users.tsx";
// import AdminMasterData from "./pages/admin/MasterData.tsx";
// import AdminCurriculum from "./pages/admin/Curriculum.tsx";
// import AdminSystem from "./pages/admin/System.tsx";
// import AdminAnnouncements from "./pages/admin/Announcements.tsx";

// function App() {
//     return (
//         <Routes>
//             {/* Public Routes */}
//             <Route path="/" element={<Welcome />} />
//             <Route path="/login" element={<Login />} />

//             {/* Student Routes */}
//             <Route path="/student/dashboard" element={<StudentDashboard />} />
//             <Route path="/student/profile" element={<StudentProfile />} />
//             <Route path="/student/schedule" element={<StudentSchedule />} />
//             <Route path="/student/grades" element={<StudentGrades />} />
//             <Route path="/student/attendance" element={<StudentAttendance />} />
//             <Route
//                 path="/student/assignments"
//                 element={<StudentAssignments />}
//             />
//             <Route path="/student/payments" element={<StudentPayments />} />

//             {/* Teacher Routes */}
//             <Route path="/teacher/dashboard" element={<TeacherDashboard />} />
//             <Route path="/teacher/classes" element={<TeacherClasses />} />
//             <Route path="/teacher/classes/:id" element={<TeacherClasses />} />
//             <Route path="/teacher/grades" element={<TeacherGrades />} />
//             <Route path="/teacher/attendance" element={<TeacherAttendance />} />
//             <Route
//                 path="/teacher/assignments"
//                 element={<TeacherAssignments />}
//             />
//             <Route path="/teacher/materials" element={<TeacherMaterials />} />
//             <Route path="/teacher/messages" element={<TeacherMessages />} />

//             {/* Parent Routes */}
//             <Route path="/parent/dashboard" element={<ParentDashboard />} />
//             <Route path="/parent/grades" element={<ParentGrades />} />
//             <Route path="/parent/attendance" element={<ParentAttendance />} />
//             <Route path="/parent/messages" element={<ParentMessages />} />
//             <Route path="/parent/payments" element={<ParentPayments />} />

//             {/* Principal Routes */}
//             <Route
//                 path="/principal/dashboard"
//                 element={<PrincipalDashboard />}
//             />
//             <Route path="/principal/academic" element={<PrincipalAcademic />} />
//             <Route path="/principal/reports" element={<PrincipalReports />} />
//             <Route
//                 path="/principal/approvals"
//                 element={<PrincipalApprovals />}
//             />
//             <Route path="/principal/teachers" element={<PrincipalTeachers />} />

//             {/* Admin Routes */}
//             <Route path="/admin/dashboard" element={<AdminDashboard />} />
//             <Route path="/admin/users" element={<AdminUsers />} />
//             <Route path="/admin/users/create" element={<AdminUsers />} />
//             <Route path="/admin/master-data" element={<AdminMasterData />} />
//             <Route
//                 path="/admin/master-data/:type"
//                 element={<AdminMasterData />}
//             />
//             <Route path="/admin/curriculum" element={<AdminCurriculum />} />
//             <Route path="/admin/system" element={<AdminSystem />} />
//             <Route
//                 path="/admin/announcements"
//                 element={<AdminAnnouncements />}
//             />
//             <Route
//                 path="/admin/announcements/create"
//                 element={<AdminAnnouncements />}
//             />
//         </Routes>
//     );
// }

// export default App;
