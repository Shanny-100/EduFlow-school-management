export type Role = 'Administrator' | 'Bursar' | 'Cashier' | 'Head Teacher' | 'Auditor';

export type DashboardParams = {
  role?: Role | Role[];
  email?: string | string[];
};

export const roles: Role[] = ['Administrator', 'Bursar', 'Cashier', 'Head Teacher', 'Auditor'];

export function isRole(value: string | string[] | undefined): value is Role {
  return typeof value === 'string' && roles.includes(value as Role);
}
