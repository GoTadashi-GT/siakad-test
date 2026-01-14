import React, { useState, useEffect } from "react";
import DashboardLayout from "../../components/layouts/DashboardLayout.tsx";
import { Card, Badge, Table } from "../../components/ui/index.tsx";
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

const gradesData = [
    {
        subject: "Mathematics",
        midterm: 92,
        final: 88,
        assignment: 90,
        average: 90,
        grade: "A",
    },
    {
        subject: "Physics",
        midterm: 85,
        final: 88,
        assignment: 86,
        average: 86.3,
        grade: "A-",
    },
    {
        subject: "Chemistry",
        midterm: 82,
        final: 85,
        assignment: 88,
        average: 85,
        grade: "B+",
    },
    {
        subject: "Biology",
        midterm: 88,
        final: 90,
        assignment: 85,
        average: 87.7,
        grade: "A-",
    },
    {
        subject: "English",
        midterm: 90,
        final: 92,
        assignment: 88,
        average: 90,
        grade: "A",
    },
    {
        subject: "Indonesian",
        midterm: 85,
        final: 87,
        assignment: 90,
        average: 87.3,
        grade: "A-",
    },
    {
        subject: "History",
        midterm: 78,
        final: 82,
        assignment: 85,
        average: 81.7,
        grade: "B+",
    },
    {
        subject: "PE",
        midterm: 95,
        final: 95,
        assignment: 90,
        average: 93.3,
        grade: "A",
    },
];

type Grade = {
    subject: string;
    midterm: number;
    final: number;
    assignment: number;
    average: number;
    grade: string;
};

export default function StudentGrades() {
    const [grades, setGrades] = useState<Grade[]>([]);
    const [overallGPA, setOverallGPA] = useState<number>(0);
    const [loading, setLoading] = useState(true);

    // const overallGPA = 3.75;

    useEffect(() => {
        const token = localStorage.getItem("auth_token");

        console.warn("Fetching grades with token:", token);
        fetch("/api/student/grades", {
            method: "GET",
            headers: {
                Authorization: `Bearer ${token}`,
                Accept: "application/json",
            },
        })
            .then(async (res) => {
                if (!res.ok) {
                    throw new Error("Unauthorized");
                }
                return res.json();
            })
            .then((data) => {
                console.warn(data);
                setGrades(data.grades);
                console.log(data.grades[0].subject.name);

                // contoh perhitungan GPA sederhana
                if (data.grades?.length) {
                    const avg =
                        data.grades.reduce(
                            (sum: number, g: Grade) => sum + g.average,
                            0
                        ) / data.grades.length;
                    console.warn("Calculated GPA:", avg);
                    setOverallGPA(Number(avg.toFixed(2)));
                }
            })
            .catch((err) => {
                console.error(err);
            })
            .finally(() => setLoading(false));
    }, []);

    if (loading) {
        return <div className="p-6">Loading grades...</div>;
    }

    return (
        <DashboardLayout
            role="student"
            roleLabel="Student Portal"
            userInitials="AS"
            userName="Ahmad Santoso"
            userRole="Student - Class XII IPA 1"
            pageTitle="Grades"
            pageSubtitle="View your academic grades and GPA"
            sidebarItems={sidebarItems}
        >
            {/* GPA Summary */}
            <div className="grid md:grid-cols-4 gap-6 mb-8">
                <Card>
                    <p className="text-sm text-slate-500 mb-1">Current GPA</p>
                    <p className="text-3xl font-bold text-primary-600">
                        {overallGPA}
                    </p>
                </Card>
                <Card>
                    <p className="text-sm text-slate-500 mb-1">Class Rank</p>
                    <p className="text-3xl font-bold text-green-600">
                        #3 of 32
                    </p>
                </Card>
                <Card>
                    <p className="text-sm text-slate-500 mb-1">Total Credits</p>
                    <p className="text-3xl font-bold text-amber-600">42</p>
                </Card>
                <Card>
                    <p className="text-sm text-slate-500 mb-1">Semester</p>
                    <p className="text-3xl font-bold text-purple-600">5th</p>
                </Card>
            </div>

            {/* Grades Table */}
            <Card>
                <div className="flex items-center justify-between mb-6">
                    <h3 className="text-lg font-bold text-slate-800">
                        Semester Grades
                    </h3>
                    <select className="input w-48 py-2">
                        <option>Semester 5 (Current)</option>
                        <option>Semester 4</option>
                        <option>Semester 3</option>
                    </select>
                </div>

                <Table
                    // Old
                    // headers={[
                    //     "Subject",
                    //     "Midterm",
                    //     "Final",
                    //     "Assignment",
                    //     "Average",
                    //     "Grade",
                    // ]}

                    headers={["Subject", "Assignment", "Grade"]}
                >
                    {/* Old */}
                    {/* Dummy : gradesData */}
                    {/* API : grades */}
                    {/* {gradesData.map((item, index) => (
                        <tr key={index}>
                            <td className="font-medium">{item.subject}</td>
                            <td>{item.midterm}</td>
                            <td>{item.final}</td>
                            <td>{item.assignment}</td>
                            <td className="font-semibold">
                                {item.average.toFixed(1)}
                            </td>
                            <td>
                                <Badge
                                    variant={
                                        item.grade.startsWith("A")
                                            ? "success"
                                            : item.grade.startsWith("B")
                                            ? "info"
                                            : "warning"
                                    }
                                >
                                    {item.grade}
                                </Badge>
                            </td>
                        </tr>
                    ))} */}

                    {grades.map((item, index) => (
                        <tr key={index}>
                            <td className="font-medium">{item.subject}</td>
                            <td>{item.assignment}</td>
                            <td>{item.grade}</td>
                        </tr>
                    ))}
                </Table>
            </Card>
        </DashboardLayout>
    );
}
