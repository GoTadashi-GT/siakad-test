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
        fetchProfileData();
    }, []);

    const fetchProfileData = () => {
        const token = localStorage.getItem("auth_token");
        if (!token) {
            setLoading(false);
            return;
        }

        fetch("http://127.0.0.1:8000/api/student/profile", {
            headers: {
                Authorization: `Bearer ${token}`,
                Accept: "application/json",
            },
        })
            .then((res) => res.json())
            .then((res) => {
                if (res.status === "success" || res.data) {
                    setStudent(res.data || res);
                }
                setLoading(false);
            })
            .catch(() => setLoading(false));
    };

    const handleUpdate = async (e: React.FormEvent<HTMLFormElement>) => {
        e.preventDefault();
        const token = localStorage.getItem("auth_token");
        const formData = new FormData(e.currentTarget);

        // HILANGKAN GUARDIAN_NAME DI SINI AGAR TIDAK ERROR 500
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
                        Authorization: `Bearer ${token}`,
                        Accept: "application/json",
                    },
                    body: JSON.stringify(payload),
                },
            );

            const res = await response.json();
            if (response.ok) {
                setStudent(res.data);
                setIsModalOpen(false);
                alert("Profile Updated Successfully!");
            } else {
                alert("Gagal update: " + (res.message || "Server Error"));
            }
        } catch (err) {
            alert("Update failed! Please check your connection.");
        }
    };

    if (loading)
        return <div className="p-20 text-center text-white">Loading...</div>;

    const initials =
        student?.full_name
            ?.split(" ")
            .map((n: any) => n[0])
            .join("")
            .toUpperCase() || "??";

    return (
        <DashboardLayout
            role="student"
            roleLabel="Student Portal"
            userInitials={initials}
            userName={student?.full_name || "Guest"}
            userRole={`Student ID: ${student?.id || "-"}`}
            pageTitle="Profile"
            pageSubtitle="View and manage your profile information"
            sidebarItems={sidebarItems}
        >
            <div className="space-y-6">
                <div className="grid lg:grid-cols-3 gap-6">
                    {/* Kolom Kiri: Avatar */}
                    <Card className="lg:col-span-1 bg-[#1e293b] text-white border-none shadow-2xl p-10">
                        <div className="flex flex-col items-center text-center">
                            <div className="w-32 h-32 rounded-full bg-slate-200 flex items-center justify-center mb-6 border-4 border-slate-700 shadow-xl">
                                <span className="text-4xl font-bold text-slate-800">
                                    {initials}
                                </span>
                            </div>
                            <h2 className="text-2xl font-bold mb-1">
                                {student?.full_name || "Student Name"}
                            </h2>
                            <p className="text-slate-400 text-sm">
                                Student ID: {student?.id || "-"}
                            </p>

                            {/* PERBAIKAN: USERNAME DINAMIS */}
                            <p className="text-slate-500 text-sm mb-8">
                                User:{" "}
                                {student?.username ||
                                    student?.email?.split("@")[0] ||
                                    "user"}
                            </p>

                            <button
                                onClick={() => setIsModalOpen(true)}
                                className="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-bold transition-all shadow-lg shadow-blue-900/20"
                            >
                                Edit Profile
                            </button>
                        </div>
                    </Card>

                    {/* Kolom Kanan: Detail Data */}
                    <Card className="lg:col-span-2 bg-[#1e293b] text-white border-none shadow-2xl p-10">
                        <div className="grid md:grid-cols-2 gap-x-12 gap-y-8">
                            <ProfileField
                                label="Full Name"
                                value={student?.full_name}
                            />
                            <ProfileField
                                label="Email"
                                value={student?.email}
                            />
                            <ProfileField
                                label="Phone"
                                value={student?.phone_number}
                            />
                            <ProfileField
                                label="Date of Birth"
                                value={
                                    student?.date_of_birth
                                        ? student.date_of_birth.split("T")[0]
                                        : "-"
                                }
                            />
                            <ProfileField
                                label="Address"
                                value={student?.home_address}
                            />
                            <ProfileField
                                label="Parent/Guardian"
                                value={
                                    // Jika ada data di array parentChildren, ambil nama parent yang pertama
                                    student?.parent_children?.length > 0
                                        ? student.parent_children[0].parent
                                              ?.full_name
                                        : "No Guardian Linked"
                                }
                                isHighlight
                            />
                        </div>
                    </Card>
                </div>

                {/* Academic Stats */}
                <Card className="bg-[#1e293b] border-none shadow-2xl p-8">
                    <h3 className="text-slate-500 text-xs font-bold uppercase tracking-widest mb-6">
                        Academic Information
                    </h3>
                    <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <AcademicStat
                            label="Current GPA"
                            value="3.75"
                            color="text-blue-400"
                        />
                        <AcademicStat
                            label="Attendance"
                            value="95%"
                            color="text-green-400"
                        />
                        <AcademicStat
                            label="Class Rank"
                            value="#3"
                            color="text-amber-400"
                        />
                        <AcademicStat
                            label="Enrolled Since"
                            value={student?.entry_year || "2022"}
                            color="text-purple-400"
                        />
                    </div>
                </Card>
            </div>

            {/* MODAL EDIT (Tanpa Guardian agar tidak error) */}
            {isModalOpen && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4">
                    <div className="bg-white w-full max-w-xl rounded-3xl overflow-hidden shadow-2xl">
                        <div className="p-6 border-b flex justify-between items-center bg-slate-50">
                            <h2 className="text-xl font-bold text-slate-800">
                                Update Profile
                            </h2>
                            <button
                                onClick={() => setIsModalOpen(false)}
                                className="text-slate-400 hover:text-slate-600 text-2xl"
                            >
                                &times;
                            </button>
                        </div>
                        <form onSubmit={handleUpdate} className="p-8 space-y-5">
                            <div className="grid md:grid-cols-2 gap-5">
                                <div className="space-y-1">
                                    <label className="text-xs font-bold text-slate-500 uppercase">
                                        Full Name
                                    </label>
                                    <input
                                        name="full_name"
                                        type="text"
                                        defaultValue={student?.full_name}
                                        className="w-full border-b-2 border-slate-200 py-2 focus:border-blue-500 outline-none transition-all"
                                    />
                                </div>
                                <div className="space-y-1">
                                    <label className="text-xs font-bold text-slate-500 uppercase">
                                        Email
                                    </label>
                                    <input
                                        name="email"
                                        type="email"
                                        defaultValue={student?.email}
                                        className="w-full border-b-2 border-slate-200 py-2 focus:border-blue-500 outline-none transition-all"
                                    />
                                </div>
                                <div className="space-y-1">
                                    <label className="text-xs font-bold text-slate-500 uppercase">
                                        Phone Number
                                    </label>
                                    <input
                                        name="phone_number"
                                        type="text"
                                        defaultValue={student?.phone_number}
                                        className="w-full border-b-2 border-slate-200 py-2 focus:border-blue-500 outline-none transition-all"
                                    />
                                </div>
                                <div className="space-y-1">
                                    <label className="text-xs font-bold text-slate-500 uppercase">
                                        Date of Birth
                                    </label>
                                    <input
                                        name="date_of_birth"
                                        type="date"
                                        defaultValue={
                                            student?.date_of_birth
                                                ? student.date_of_birth.split(
                                                      "T",
                                                  )[0]
                                                : ""
                                        }
                                        className="w-full border-b-2 border-slate-200 py-2 focus:border-blue-500 outline-none transition-all"
                                    />
                                </div>
                            </div>
                            <div className="space-y-1">
                                <label className="text-xs font-bold text-slate-500 uppercase">
                                    Home Address
                                </label>
                                <textarea
                                    name="home_address"
                                    defaultValue={student?.home_address}
                                    className="w-full border-b-2 border-slate-200 py-2 focus:border-blue-500 outline-none transition-all"
                                    rows={2}
                                />
                            </div>
                            <div className="flex justify-end gap-4 mt-4">
                                <button
                                    type="button"
                                    onClick={() => setIsModalOpen(false)}
                                    className="px-6 py-2 text-slate-400 font-bold"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    className="px-10 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all"
                                >
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </DashboardLayout>
    );
}

// Komponen Pendukung
function ProfileField({
    label,
    value,
    isHighlight,
}: {
    label: string;
    value: any;
    isHighlight?: boolean;
}) {
    return (
        <div className="border-b border-slate-700 pb-2">
            <p className="text-xs font-bold text-slate-500 uppercase tracking-tighter mb-1">
                {label}
            </p>
            <p
                className={`text-lg ${isHighlight ? "text-blue-400 font-bold" : "text-slate-200"}`}
            >
                {value || "-"}
            </p>
        </div>
    );
}

function AcademicStat({
    label,
    value,
    color,
}: {
    label: string;
    value: string;
    color: string;
}) {
    return (
        <div className="bg-slate-800/50 p-6 rounded-2xl border border-slate-700/50">
            <p className="text-[10px] font-black uppercase text-slate-500 mb-1">
                {label}
            </p>
            <p className={`text-3xl font-black ${color}`}>{value}</p>
        </div>
    );
}
