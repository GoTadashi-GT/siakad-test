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
    // 1. TAMBAHKAN STATE MODAL
    const [isModalOpen, setIsModalOpen] = useState(false);

    useEffect(() => {
        fetch("http://127.0.0.1:8000/api/student/profile")
            .then((res) => res.json())
            .then((res) => {
                console.warn(res);
                if (res.status === "success") {
                    setStudent(res.data);
                }
                setLoading(false);
            })
            .catch((err) => {
                console.error("Gagal ambil data:", err);
                setLoading(false);
            });
    }, []);

    if (loading)
        return (
            <div className="p-20 text-center">
                Menghubungkan ke PostgreSQL...
            </div>
        );

    const initials = student?.full_name
        ? student.full_name
              .split(" ")
              .map((n: string) => n[0])
              .join("")
              .toUpperCase()
        : "AS";
    const handleUpdate = async (e: React.FormEvent<HTMLFormElement>) => {
        e.preventDefault();

        // Mengambil data dari form
        const formData = new FormData(e.currentTarget);
        const data = {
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
                    },
                    body: JSON.stringify(data),
                },
            );

            const res = await response.json();

            if (res.status === "success") {
                // Update tampilan secara realtime tanpa refresh
                setStudent(res.data);
                setIsModalOpen(false);
                alert("Profile berhasil diperbarui!");
            } else {
                alert("Gagal memperbarui: " + res.message);
            }
        } catch (err) {
            console.error("Error update:", err);
            alert("Terjadi kesalahan koneksi ke server.");
        }
    };
    return (
        <DashboardLayout
            role="student"
            roleLabel="Student Portal"
            userInitials={initials}
            userName={student?.full_name || "Ahmad Santoso"}
            userRole={`Student - Entry Year ${student?.entry_year || "2022"}`}
            pageTitle="Profile"
            pageSubtitle="View and manage your profile information"
            sidebarItems={sidebarItems}
        >
            <div className="grid lg:grid-cols-3 gap-6 relative">
                {/* Profile Card Kiri */}
                <Card className="lg:col-span-1">
                    <div className="flex flex-col items-center text-center">
                        <div className="w-32 h-32 rounded-full bg-primary-100 flex items-center justify-center mb-4">
                            <span className="text-4xl font-bold text-primary-600">
                                {initials}
                            </span>
                        </div>
                        <h2 className="text-xl font-bold text-slate-400">
                            {student?.full_name || "Ahmad Santoso"}
                        </h2>
                        <p className="text-slate-500">
                            Student ID: {student?.id || "1"}
                        </p>
                        <p className="text-slate-500">
                            User: {student?.user?.username || "ahmad123"}
                        </p>
                        {/* 2. TAMBAHKAN ONCLICK UNTUK BUKA MODAL */}
                        <button
                            onClick={() => setIsModalOpen(true)}
                            className="btn btn-primary  mt-4 bg-blue-600 text-white px-4 py-2 rounded"
                        >
                            Edit Profile
                        </button>
                    </div>
                </Card>

                {/* Personal Information */}
                <Card className="lg:col-span-2">
                    <h3 className="text-lg font-bold text-slate-800 mb-4 text-left">
                        Personal Information
                    </h3>
                    <div className="grid md:grid-cols-2 gap-4 text-left">
                        <div>
                            <label className="text-sm text-slate-500">
                                Full Name
                            </label>
                            <p className="font-medium text-slate-500 border-b pb-1">
                                {student?.full_name || "-"}
                            </p>
                        </div>
                        <div>
                            <label className="text-sm text-slate-500">
                                Email
                            </label>
                            <p className="font-medium text-slate-500 border-b pb-1">
                                {student?.email || "-"}
                            </p>
                        </div>
                        <div>
                            <label className="text-sm text-slate-500">
                                Phone
                            </label>
                            <p className="font-medium text-slate-500 border-b pb-1">
                                {student?.phone_number || "-"}
                            </p>
                        </div>
                        <div>
                            <label className="text-sm text-slate-500">
                                Date of Birth
                            </label>
                            <p className="font-medium text-slate-500 border-b pb-1">
                                {student?.date_of_birth
                                    ? student.date_of_birth.split("T")[0]
                                    : "-"}
                            </p>
                        </div>

                        <div>
                            <label className="text-sm text-slate-500">
                                Address
                            </label>
                            <p className="font-medium text-slate-500 border-b pb-1">
                                {student?.home_address || "-"}
                            </p>
                        </div>
                        <div>
                            <label className="text-sm text-slate-500">
                                Parent/Guardian
                            </label>
                            <p className="font-medium text-slate-500 border-b pb-1">
                                {student?.parents?.[0]?.full_name ||
                                    "Budi Santoso"}
                            </p>
                        </div>
                    </div>
                </Card>

                {/* Academic Information Bawah */}
                <Card className="lg:col-span-3">
                    <h3 className="text-lg font-bold text-slate-500 mb-4 text-left">
                        Academic Information
                    </h3>
                    <div className="grid md:grid-cols-4 gap-4">
                        <div className="p-4 bg-slate-50 rounded-lg">
                            <p className="text-sm text-slate-500">
                                Current GPA
                            </p>
                            <p className="text-2xl font-bold text-primary-600">
                                3.75
                            </p>
                        </div>
                        <div className="p-4 bg-slate-50 rounded-lg">
                            <p className="text-sm text-slate-500">Attendance</p>
                            <p className="text-2xl font-bold text-green-600">
                                95%
                            </p>
                        </div>
                        <div className="p-4 bg-slate-50 rounded-lg">
                            <p className="text-sm text-slate-500">Class Rank</p>
                            <p className="text-2xl font-bold text-amber-600">
                                #3
                            </p>
                        </div>
                        <div className="p-4 bg-slate-50 rounded-lg">
                            <p className="text-sm text-slate-500">
                                Enrolled Since
                            </p>
                            <p className="text-2xl font-bold text-purple-600">
                                {student?.entry_year || "2022"}
                            </p>
                        </div>
                    </div>
                </Card>

                {/* --- MODAL EDIT PROFILE --- */}
                {isModalOpen && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
                        <div className="bg-white w-full max-w-2xl rounded-xl shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
                            <div className="p-6 border-b flex justify-between items-center">
                                <h2 className="text-xl font-bold text-slate-800">
                                    Edit Profile Information
                                </h2>
                                <button
                                    onClick={() => setIsModalOpen(false)}
                                    className="text-slate-400 hover:text-slate-600 text-2xl"
                                >
                                    &times;
                                </button>
                            </div>

                            <form
                                onSubmit={handleUpdate}
                                className="p-6 grid md:grid-cols-2 gap-4 text-left"
                            >
                                <div className="flex flex-col gap-1">
                                    <label className="text-sm font-semibold text-slate-600">
                                        Full Name
                                    </label>
                                    <input
                                        name="full_name" // TAMBAHKAN NAME
                                        type="text"
                                        defaultValue={student?.full_name}
                                        className="border border-slate-300 rounded-md p-2 text-slate-800 focus:ring-2 focus:ring-blue-500 outline-none"
                                    />
                                </div>
                                <div className="flex flex-col gap-1">
                                    <label className="text-sm font-semibold text-slate-600">
                                        Email
                                    </label>
                                    <input
                                        name="email" // TAMBAHKAN NAME
                                        type="email"
                                        defaultValue={student?.email}
                                        className="border border-slate-300 rounded-md p-2 text-slate-800 focus:ring-2 focus:ring-blue-500 outline-none"
                                    />
                                </div>
                                <div className="flex flex-col gap-1">
                                    <label className="text-sm font-semibold text-slate-600">
                                        Phone
                                    </label>
                                    <input
                                        name="phone_number" // TAMBAHKAN NAME
                                        type="text"
                                        defaultValue={student?.phone_number}
                                        className="border border-slate-300 rounded-md p-2 text-slate-800 focus:ring-2 focus:ring-blue-500 outline-none"
                                    />
                                </div>
                                <div className="flex flex-col gap-1">
                                    <label className="text-sm font-semibold text-slate-600">
                                        Date of Birth
                                    </label>
                                    <input
                                        name="date_of_birth" // TAMBAHKAN NAME
                                        type="date"
                                        defaultValue={
                                            student?.date_of_birth
                                                ? student.date_of_birth.split(
                                                      "T",
                                                  )[0]
                                                : ""
                                        }
                                        className="border border-slate-300 rounded-md p-2 text-slate-800 focus:ring-2 focus:ring-blue-500 outline-none"
                                    />
                                </div>
                                <div className="md:col-span-2 flex flex-col gap-1">
                                    <label className="text-sm font-semibold text-slate-600">
                                        Address
                                    </label>
                                    <textarea
                                        name="home_address" // TAMBAHKAN NAME
                                        rows={2}
                                        defaultValue={student?.home_address}
                                        className="border border-slate-300 rounded-md p-2 text-slate-800 focus:ring-2 focus:ring-blue-500 outline-none"
                                    />
                                </div>

                                {/* Button tetap sama */}
                                <div className="md:col-span-2 flex justify-end gap-3 mt-4">
                                    <button
                                        type="button"
                                        onClick={() => setIsModalOpen(false)}
                                        className="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-md"
                                    >
                                        Cancel
                                    </button>
                                    <button
                                        type="submit"
                                        className="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-md shadow-md"
                                    >
                                        Update Profile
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
