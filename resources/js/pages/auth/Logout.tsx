export default async function StudentGrades() {
    const token = localStorage.getItem("auth_token");

    await fetch("/api/logout", {
        method: "POST",
        headers: {
            Authorization: `Bearer ${token}`,
            Accept: "application/json",
        },
    });

    /* HAPUS TOKEN */
    localStorage.removeItem("auth_token");
    localStorage.removeItem("user_role");
    localStorage.removeItem("user_email");

    /* redirect ke login */
    // window.location.href = "/login";
    return;
}
