import React from 'react';

interface CardProps {
  children: React.ReactNode;
  className?: string;
}

export function Card({ children, className = '' }: CardProps) {
  return <div className={`card p-6 ${className}`}>{children}</div>;
}

interface BadgeProps {
  children: React.ReactNode;
  variant?: 'success' | 'warning' | 'danger' | 'info';
  className?: string;
}

export function Badge({ children, variant = 'info', className = '' }: BadgeProps) {
  const variants = {
    success: 'badge-success',
    warning: 'badge-warning',
    danger: 'badge-danger',
    info: 'badge-info',
  };
  return <span className={`badge ${variants[variant]} ${className}`}>{children}</span>;
}

interface ButtonProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
  variant?: 'primary' | 'secondary' | 'ghost';
  children: React.ReactNode;
}

export function Button({ variant = 'primary', children, className = '', ...props }: ButtonProps) {
  const variants = {
    primary: 'btn-primary',
    secondary: 'btn-secondary',
    ghost: 'btn-ghost',
  };
  return (
    <button className={`btn ${variants[variant]} ${className}`} {...props}>
      {children}
    </button>
  );
}

interface InputProps extends React.InputHTMLAttributes<HTMLInputElement> {
  icon?: React.ReactNode;
}

export function Input({ icon, className = '', ...props }: InputProps) {
  if (icon) {
    return (
      <div className="relative">
        <span className="input-icon">{icon}</span>
        <input className={`input input-with-icon ${className}`} {...props} />
      </div>
    );
  }
  return <input className={`input ${className}`} {...props} />;
}

interface StatCardProps {
  title: string;
  value: string | number;
  icon: React.ReactNode;
  color?: 'blue' | 'green' | 'amber' | 'purple' | 'rose';
  badge?: React.ReactNode;
  progress?: number;
}

export function StatCard({ title, value, icon, color = 'blue', badge, progress }: StatCardProps) {
  const colorClasses = {
    blue: 'stat-card-blue',
    green: 'stat-card-green',
    amber: 'stat-card-amber',
    purple: 'stat-card-purple',
    rose: 'stat-card-rose',
  };

  return (
    <div className="card p-6 relative overflow-hidden">
      <div className={`absolute top-0 right-0 w-24 h-24 ${colorClasses[color]} rounded-full opacity-10 -mr-8 -mt-8`} />
      <div className="flex items-center justify-between mb-4">
        <div className={`w-12 h-12 rounded-xl ${colorClasses[color]} flex items-center justify-center`}>
          {icon}
        </div>
        {badge}
      </div>
      <h3 className="text-3xl font-bold text-slate-800 mb-1">{value}</h3>
      <p className="text-slate-500 text-sm">{title}</p>
      {progress !== undefined && (
        <div className="mt-4 h-2 bg-slate-100 rounded-full overflow-hidden">
          <div className={`h-full ${colorClasses[color]} rounded-full`} style={{ width: `${progress}%` }} />
        </div>
      )}
    </div>
  );
}

interface TableProps {
  headers: string[];
  children: React.ReactNode;
}

export function Table({ headers, children }: TableProps) {
  return (
    <div className="table-container">
      <table className="table">
        <thead>
          <tr>
            {headers.map((header, index) => (
              <th key={index}>{header}</th>
            ))}
          </tr>
        </thead>
        <tbody>{children}</tbody>
      </table>
    </div>
  );
}
