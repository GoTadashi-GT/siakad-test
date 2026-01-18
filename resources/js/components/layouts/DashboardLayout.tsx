import React, { useState } from "react";
import { Link, usePage, router } from "@inertiajs/react";
import { useAuth } from "@/hooks/useAuth";

interface SidebarItem {
    path: string;
    label: string;
    icon: React.ReactNode;
}

interface DashboardLayoutProps {
    children: React.ReactNode;
    // role: string;
    // roleLabel: string;
    // userInitials: string;
    // userName: string;
    // userRole: string;
    pageTitle: string;
    pageSubtitle?: string;
    sidebarItems: SidebarItem[];
}

// Icons Component
const Icons = {
    menu: (
        <svg
            className="w-6 h-6 text-slate-600"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth="2"
                d="M4 6h16M4 12h16M4 18h16"
            />
        </svg>
    ),
    search: (
        <svg
            className="w-5 h-5 text-slate-400"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
            />
        </svg>
    ),
    notification: (
        <svg
            className="w-6 h-6 text-slate-600"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth="2"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
            />
        </svg>
    ),
    message: (
        <svg
            className="w-6 h-6 text-slate-600"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth="2"
                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"
            />
        </svg>
    ),
    logout: (
        <svg
            className="w-5 h-5"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth="2"
                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
            />
        </svg>
    ),
    book: (
        <svg
            className="w-6 h-6 text-white"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth="2"
                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
            />
        </svg>
    ),
};

export default function DashboardLayout({
    children,
    // role,
    // roleLabel,
    // userInitials,
    // userName,
    // userRole,
    pageTitle,
    pageSubtitle,
    sidebarItems,
}: DashboardLayoutProps) {
    const [sidebarOpen, setSidebarOpen] = useState(false);
    const { user, loading } = useAuth();
    const page = usePage();

    // Jika belum login, redirect ke halaman login
    if (loading) return null;
    if (!user) {
        router.visit("/login");
        return null;
    }
    const roleLabel = user.role + " Portal";

    const toggleSidebar = () => setSidebarOpen(!sidebarOpen);
    const closeSidebar = () => setSidebarOpen(false);

    const handleLogout = async () => {
        const token = localStorage.getItem("auth_token");

        await fetch("/api/logout", {
            method: "POST",
            headers: {
                Authorization: `Bearer ${token}`,
                Accept: "application/json",
            },
        });

        localStorage.removeItem("auth_token");
        localStorage.removeItem("user_role");
        localStorage.removeItem("user_email");

        router.visit("/login");
    };

    return (
        <div className="bg-slate-100 min-h-screen">
            <div className="flex">
                {/* Sidebar */}
                <aside
                    className={`sidebar w-64 fixed lg:relative lg:translate-x-0 transform transition-transform duration-300 z-50 ${
                        sidebarOpen ? "translate-x-0" : "-translate-x-full"
                    }`}
                >
                    <div className="p-6">
                        {/* Logo */}
                        <div className="flex items-center gap-3 mb-8">
                            <div className="w-10 h-10 rounded-xl gradient-primary flex items-center justify-center">
                                {Icons.book}
                            </div>
                            <div>
                                <h1 className="text-white font-bold text-lg">
                                    SIAKAD
                                </h1>
                                <p className="text-slate-400 text-xs">
                                    {roleLabel}
                                </p>
                            </div>
                        </div>

                        {/* Navigation */}
                        <nav className="space-y-1">
                            {sidebarItems.map((item) => (
                                <Link
                                    key={item.path}
                                    href={item.path}
                                    className={`sidebar-item ${
                                        page.props.pathname === item.path
                                            ? "active"
                                            : ""
                                    }`}
                                    onClick={closeSidebar}
                                >
                                    {item.icon}
                                    {item.label}
                                </Link>
                            ))}
                        </nav>
                    </div>

                    {/* User Profile */}
                    <div className="absolute bottom-0 left-0 right-0 p-4 border-t border-slate-700">
                        <div className="flex items-center gap-3">
                            <div className="w-10 h-10 rounded-full bg-slate-600 flex items-center justify-center">
                                <span className="text-white font-semibold">
                                    {user.initials}
                                </span>
                            </div>
                            <div className="flex-1 min-w-0">
                                <p className="text-white text-sm font-medium truncate">
                                    {user.name}
                                </p>
                                <p className="text-slate-400 text-xs truncate">
                                    {user.userRole}
                                </p>
                            </div>
                            {/* <Link
                                href="/login"
                                className="text-slate-400 hover:text-white transition-colors"
                            >
                                {Icons.logout}
                            </Link> */}
                            <button
                                onClick={handleLogout}
                                className="text-slate-400 hover:text-white transition-colors"
                            >
                                {Icons.logout}
                            </button>
                        </div>
                    </div>
                </aside>

                {/* Main Content */}
                <main className="flex-1 lg:ml-0 min-h-screen">
                    {/* Top Navigation */}
                    <header className="bg-white shadow-sm sticky top-0 z-40">
                        <div className="flex items-center justify-between px-4 lg:px-8 py-4">
                            {/* Mobile Menu Button */}
                            <button
                                onClick={toggleSidebar}
                                className="lg:hidden p-2 rounded-lg hover:bg-slate-100 transition-colors"
                            >
                                {Icons.menu}
                            </button>

                            {/* Page Title */}
                            <div className="hidden lg:block">
                                <h2 className="text-xl font-bold text-slate-800">
                                    {pageTitle}
                                </h2>
                                {pageSubtitle && (
                                    <p className="text-sm text-slate-500">
                                        {pageSubtitle}
                                    </p>
                                )}
                            </div>

                            {/* Search & Actions */}
                            <div className="flex items-center gap-4">
                                {/* Search */}
                                <div className="hidden md:block relative">
                                    <input
                                        type="text"
                                        placeholder="Search..."
                                        className="input w-64 pl-10 py-2"
                                    />
                                    <span className="absolute left-3 top-1/2 -translate-y-1/2">
                                        {Icons.search}
                                    </span>
                                </div>

                                {/* Notifications */}
                                <button className="relative p-2 rounded-lg hover:bg-slate-100 transition-colors">
                                    {Icons.notification}
                                    <span className="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full" />
                                </button>

                                {/* Messages */}
                                <button className="relative p-2 rounded-lg hover:bg-slate-100 transition-colors">
                                    {Icons.message}
                                </button>
                            </div>
                        </div>
                    </header>

                    {/* Content Area */}
                    <div className="p-4 lg:p-8">{children}</div>
                </main>
            </div>

            {/* Mobile Sidebar Overlay */}
            {sidebarOpen && (
                <div
                    className="fixed inset-0 bg-black/50 z-40 lg:hidden"
                    onClick={closeSidebar}
                />
            )}
        </div>
    );
}
