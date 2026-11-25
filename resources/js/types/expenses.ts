export type ExpenseStatus = 'submitted' | 'approved' | 'rejected';

export type ExpenseRow = {
    id: number;
    merchant: string;
    description: string | null;
    category: string;
    amount: string;
    spentOn: string;
    status: ExpenseStatus;
    submittedBy: string;
    canReview: boolean;
};

export type CategoryOption = {
    value: string;
    label: string;
};

export type SpendingSummary = {
    approvedThisMonth: string;
    approvedCount: number;
    awaitingApproval: number;
    byCategory: { category: string; amount: string }[];
};
