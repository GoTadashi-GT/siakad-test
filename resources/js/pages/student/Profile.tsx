import React, { useState, useEffect } from "react";
import DashboardLayout from "../../components/layouts/DashboardLayout.tsx";
import { Card } from "../../components/ui/index.tsx";
import {
    DashboardIcon,
    ProfileIcon,
    ScheduleIcon,
    GradesIcon,
    AttendanceIcon,
    AssignmentsIcon,
    PaymentsIcon,
} from "../../components/icons/index.tsx";

const sidebarItems = [
    { path: "/student/dashboard", label: "Dashboard", icon: <DashboardIcon /> },
    { path: "/student/profile", label: "Profile", icon: <ProfileIcon /> },
    { path: "/student/schedule", label: "Schedule", icon: <ScheduleIcon /> },
    { path: "/student/grades", label: "Grades", icon: <GradesIcon /> },
    {
        path: "/student/attendance",
        label: "Attendance",
        icon: <AttendanceIcon />,
    },
    {
        path: "/student/assignments",
        label: "Assignments",
        icon: <AssignmentsIcon />,
    },
    { path: "/student/payments", label: "Payments", icon: <PaymentsIcon /> },
];

export default function StudentProfile() {
    const [student, setStudent] = useState<any>(null);
    const [loading, setLoading] = useState(true);
    const [isModalOpen, setIsModalOpen] = useState(false);

    useEffect(() => {
        const token = localStorage.getItem("auth_token");

        // Jika token tidak ada, langsung stop loading dan beri pesan
        if (!token) {
            console.error("Token tidak ditemukan di LocalStorage!");
            setLoading(false);
            return;
        }

        fetch("http://127.0.0.1:8000/api/student/profile", {
            headers: {
                Authorization: `Bearer ${token}`,
                Accept: "application/json",
            },
        })
            .then((res) => {
                if (res.status === 401) throw new Error("Unauthenticated");
                return res.json();
            })
            .then((res) => {
                console.log("Raw Response dari Laravel:", res);
                // Menyesuaikan struktur data Alexa Johnson
                if (res.status === "success" && res.data) {
                    setStudent(res.data);
                } else if (res.full_name) {
                    // Backup jika response langsung object student
                    setStudent(res);
                }
                setLoading(false);
            })
            .catch((err) => {
                console.error("Fetch Error:", err.message);
                setLoading(false);
            });
    }, []);

    if (loading)
        return (
            <div className="p-20 text-center flex flex-col items-center gap-4">
                <div className="w-10 h-10 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                <p className="text-slate-500 font-medium">
                    Loading Alexa's Profile...
                </p>
            </div>
        );

    // Hitung Inisial (Contoh: Alexa Johnson -> AJ)
    const initials = student?.full_name
        ? student.full_name
              .split(" ")
              .map((n: string) => n[0])
              .join("")
              .toUpperCase()
        : "??";

    const handleUpdate = async (e: React.FormEvent<HTMLFormElement>) => {
        e.preventDefault();
        const token = localStorage.getItem("token");
        const formData = new FormData(e.currentTarget);

        const payload = {
            full_name: formData.get("full_name"),
            email: formData.get("email"),
            phone_number: formData.get("phone_number"),
            date_of_birth: formData.get("date_of_birth"),
            home_address: formData.get("home_address"),
        };

        try {
            const response = await fetch(
                "http://127.0.0.1:8000/api/student/profile/update",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json",
                        Authorization: `Bearer ${token}`,
                    },
                    body: JSON.stringify(payload),
                },
            );

            const res = await response.json();
            if (res.status === "success") {
                setStudent(res.data);
                setIsModalOpen(false);
                alert("Profile Updated Successfully!");
            }
        } catch (err) {
            alert("Update failed. Check console for details.");
        }
    };

    return (
        <DashboardLayout
            role="student"
            roleLabel="Student Portal"
            userInitials={initials}
            userName={student?.full_name || "Guest Student"}
            userRole={`Student - Entry Year ${student?.entry_year || "N/A"}`}
            pageTitle="Profile"
            pageSubtitle="View and manage your profile information"
            sidebarItems={sidebarItems}
        >
            <div className="grid lg:grid-cols-3 gap-6 relative">
                <Card className="lg:col-span-1">
                    <div className="flex flex-col items-center text-center">
                        <div className="w-32 h-32 rounded-full bg-blue-100 flex items-center justify-center mb-4 border-4 border-white shadow-sm">
                            <span className="text-4xl font-bold text-blue-600">
                                {initials}
                            </span>
                        </div>
                        <h2 className="text-xl font-bold text-slate-800">
                            {student?.full_name || "Name Not Set"}
                        </h2>
                        <p className="text-slate-500 text-sm">
                            Student ID: {student?.id || "-"}
                        </p>
                        <div className="mt-2 px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full uppercase">
                            Active Student
                        </div>
                        <button
                            onClick={() => setIsModalOpen(true)}
                            className="mt-6 w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg transition-all font-semibold shadow-md"
                        >
                            Edit Profile
                        </button>
                    </div>
                </Card>

                <Card className="lg:col-span-2">
                    <h3 className="text-lg font-bold text-slate-800 mb-4 border-b pb-2">
                        Personal Information
                    </h3>
                    <div className="grid md:grid-cols-2 gap-6">
                        <div>
                            <label className="text-xs font-bold text-slate-400 uppercase tracking-wider">
                                Full Name
                            </label>
                            <p className="font-semibold text-slate-700 text-lg">
                                {student?.full_name || "-"}
                            </p>
                        </div>
                        <div>
                            <label className="text-xs font-bold text-slate-400 uppercase tracking-wider">
                                Email Address
                            </label>
                            <p className="font-semibold text-slate-700 text-lg">
                                {student?.email || "-"}
                            </p>
                        </div>
                        <div>
                            <label className="text-xs font-bold text-slate-400 uppercase tracking-wider">
                                Phone Number
                            </label>
                            <p className="font-semibold text-slate-700 text-lg">
                                {student?.phone_number || "-"}
                            </p>
                        </div>
                        <div>
                            <label className="text-xs font-bold text-slate-400 uppercase tracking-wider">
                                Date of Birth
                            </label>
                            <p className="font-semibold text-slate-700 text-lg">
                                {student?.date_of_birth
                                    ? student.date_of_birth.split("T")[0]
                                    : "-"}
                            </p>
                        </div>
                        <div className="md:col-span-2">
                            <label className="text-xs font-bold text-slate-400 uppercase tracking-wider">
                                Home Address
                            </label>
                            <p className="font-semibold text-slate-700 text-lg leading-relaxed">
                                {student?.home_address || "-"}
                            </p>
                        </div>
                    </div>
                </Card>

                <Card className="lg:col-span-3">
                    <h3 className="text-lg font-bold text-slate-800 mb-4">
                        Academic Summary
                    </h3>
                    <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <AcademicStat label="GPA" value="3.75" color="blue" />
                        <AcademicStat
                            label="Attendance"
                            value="95%"
                            color="green"
                        />
                        <AcademicStat
                            label="Class ID"
                            value={`#${student?.class_id || "N/A"}`}
                            color="amber"
                        />
                        <AcademicStat
                            label="Entry Year"
                            value={student?.entry_year || "-"}
                            color="purple"
                        />
                    </div>
                </Card>

                {/* MODAL EDIT */}
                {isModalOpen && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                        <div className="bg-white w-full max-w-2xl rounded-2xl shadow-2xl animate-in fade-in zoom-in duration-200">
                            <div className="p-6 border-b flex justify-between items-center bg-slate-50 rounded-t-2xl">
                                <h2 className="text-xl font-bold text-slate-800">
                                    Update Profile
                                </h2>
                                <button
                                    onClick={() => setIsModalOpen(false)}
                                    className="text-slate-400 hover:text-slate-600 text-3xl"
                                >
                                    &times;
                                </button>
                            </div>
                            <form
                                onSubmit={handleUpdate}
                                className="p-6 grid md:grid-cols-2 gap-5"
                            >
                                <div className="space-y-1">
                                    <label className="text-sm font-bold text-slate-600">
                                        Full Name
                                    </label>
                                    <input
                                        name="full_name"
                                        type="text"
                                        defaultValue={student?.full_name}
                                        className="w-full border-2 border-slate-100 p-2.5 rounded-xl focus:border-blue-500 outline-none transition-all"
                                    />
                                </div>
                                <div className="space-y-1">
                                    <label className="text-sm font-bold text-slate-600">
                                        Email
                                    </label>
                                    <input
                                        name="email"
                                        type="email"
                                        defaultValue={student?.email}
                                        className="w-full border-2 border-slate-100 p-2.5 rounded-xl focus:border-blue-500 outline-none transition-all"
                                    />
                                </div>
                                <div className="md:col-span-2 flex justify-end gap-3 mt-4">
                                    <button
                                        type="button"
                                        onClick={() => setIsModalOpen(false)}
                                        className="px-6 py-2 text-slate-500 font-bold"
                                    >
                                        Cancel
                                    </button>
                                    <button
                                        type="submit"
                                        className="px-8 py-2 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200"
                                    >
                                        Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                )}
            </div>
        </DashboardLayout>
    );
}

// Helper component untuk statistik agar kode lebih bersih
function AcademicStat({
    label,
    value,
    color,
}: {
    label: string;
    value: string;
    color: string;
}) {
    const colors: any = {
        blue: "bg-blue-50 border-blue-100 text-blue-800",
        green: "bg-green-50 border-green-100 text-green-800",
        amber: "bg-amber-50 border-amber-100 text-amber-800",
        purple: "bg-purple-50 border-purple-100 text-purple-800",
    };
    return (
        <div className={`p-5 rounded-2xl border ${colors[color]}`}>
            <p className="text-xs font-black uppercase opacity-60 mb-1">
                {label}
            </p>
            <p className="text-3xl font-black">{value}</p>
        </div>
    );
}
