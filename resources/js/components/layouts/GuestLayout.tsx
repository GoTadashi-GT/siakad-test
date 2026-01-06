import React from 'react';

interface GuestLayoutProps {
  children: React.ReactNode;
  title?: string;
}

export default function GuestLayout({ children, title = 'SIAKAD - School Academic Information System' }: GuestLayoutProps) {
  React.useEffect(() => {
    document.title = title;
  }, [title]);

  return (
    <div className="bg-slate-50 min-h-screen">
      {children}
    </div>
  );
}
