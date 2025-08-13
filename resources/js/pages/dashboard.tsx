import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

export default function Dashboard() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            <div className="flex h-full flex-1 flex-col gap-6 p-6">
                {/* Welcome Section */}
                <div className="bg-gradient-to-r from-purple-50 to-blue-50 dark:from-purple-900/20 dark:to-blue-900/20 rounded-xl p-6">
                    <h1 className="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                        🎼 Choir Chairperson Selection Dashboard
                    </h1>
                    <p className="text-gray-600 dark:text-gray-400 mb-4">
                        Manage the AHP decision support system for selecting the best choir chairperson candidate.
                    </p>
                    <Link
                        href={route('home')}
                        className="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors"
                    >
                        🏠 Go to AHP Interface
                    </Link>
                </div>

                {/* Quick Actions */}
                <div className="grid md:grid-cols-3 gap-6">
                    <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                        <div className="flex items-center mb-4">
                            <div className="text-2xl mr-3">👥</div>
                            <h2 className="text-lg font-semibold">Candidates</h2>
                        </div>
                        <p className="text-gray-600 dark:text-gray-400 mb-4">
                            View all candidates and their profiles in the selection process.
                        </p>
                        <Link
                            href="/?tab=candidates"
                            className="inline-block text-purple-600 hover:text-purple-700 font-medium"
                        >
                            View Candidates →
                        </Link>
                    </div>

                    <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                        <div className="flex items-center mb-4">
                            <div className="text-2xl mr-3">⚖️</div>
                            <h2 className="text-lg font-semibold">Evaluate</h2>
                        </div>
                        <p className="text-gray-600 dark:text-gray-400 mb-4">
                            Participate in pairwise comparisons to help determine the best candidate.
                        </p>
                        <Link
                            href="/?tab=evaluate"
                            className="inline-block text-purple-600 hover:text-purple-700 font-medium"
                        >
                            Start Evaluating →
                        </Link>
                    </div>

                    <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                        <div className="flex items-center mb-4">
                            <div className="text-2xl mr-3">🏆</div>
                            <h2 className="text-lg font-semibold">Results</h2>
                        </div>
                        <p className="text-gray-600 dark:text-gray-400 mb-4">
                            View the current rankings and final results based on AHP analysis.
                        </p>
                        <Link
                            href="/?tab=results"
                            className="inline-block text-purple-600 hover:text-purple-700 font-medium"
                        >
                            View Results →
                        </Link>
                    </div>
                </div>

                {/* Information Section */}
                <div className="grid md:grid-cols-2 gap-6">
                    <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                        <h2 className="text-lg font-semibold mb-4 flex items-center">
                            <span className="text-xl mr-2">📊</span>
                            About AHP
                        </h2>
                        <div className="space-y-3 text-sm text-gray-600 dark:text-gray-400">
                            <p>
                                The Analytical Hierarchy Process (AHP) is a structured decision-making method that helps in:
                            </p>
                            <ul className="list-disc ml-5 space-y-1">
                                <li>Breaking down complex decisions into simpler pairwise comparisons</li>
                                <li>Converting subjective judgments into objective numerical rankings</li>
                                <li>Ensuring consistency in evaluation through mathematical validation</li>
                                <li>Providing transparent and defensible decision outcomes</li>
                            </ul>
                        </div>
                    </div>

                    <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                        <h2 className="text-lg font-semibold mb-4 flex items-center">
                            <span className="text-xl mr-2">🎯</span>
                            Evaluation Criteria
                        </h2>
                        <div className="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <div className="flex items-center">
                                <span className="w-2 h-2 bg-purple-500 rounded-full mr-3"></span>
                                Communication Skills
                            </div>
                            <div className="flex items-center">
                                <span className="w-2 h-2 bg-blue-500 rounded-full mr-3"></span>
                                Organizational Experience
                            </div>
                            <div className="flex items-center">
                                <span className="w-2 h-2 bg-green-500 rounded-full mr-3"></span>
                                Contributions to Organization
                            </div>
                            <div className="flex items-center">
                                <span className="w-2 h-2 bg-orange-500 rounded-full mr-3"></span>
                                Musical Knowledge
                            </div>
                            <div className="flex items-center">
                                <span className="w-2 h-2 bg-red-500 rounded-full mr-3"></span>
                                Interpersonal Skills
                            </div>
                        </div>
                    </div>
                </div>

                {/* How to Use */}
                <div className="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-6">
                    <h2 className="text-lg font-semibold mb-4 text-blue-900 dark:text-blue-100">
                        🚀 How to Use the System
                    </h2>
                    <div className="grid md:grid-cols-4 gap-4">
                        <div className="text-center">
                            <div className="text-2xl mb-2">1️⃣</div>
                            <h3 className="font-medium text-blue-900 dark:text-blue-100 mb-1">Review Candidates</h3>
                            <p className="text-sm text-blue-700 dark:text-blue-300">
                                Familiarize yourself with all candidates and their backgrounds
                            </p>
                        </div>
                        <div className="text-center">
                            <div className="text-2xl mb-2">2️⃣</div>
                            <h3 className="font-medium text-blue-900 dark:text-blue-100 mb-1">Make Comparisons</h3>
                            <p className="text-sm text-blue-700 dark:text-blue-300">
                                Compare candidates pairwise across different criteria
                            </p>
                        </div>
                        <div className="text-center">
                            <div className="text-2xl mb-2">3️⃣</div>
                            <h3 className="font-medium text-blue-900 dark:text-blue-100 mb-1">Submit Evaluations</h3>
                            <p className="text-sm text-blue-700 dark:text-blue-300">
                                Use the 1-9 scale to indicate preference strength
                            </p>
                        </div>
                        <div className="text-center">
                            <div className="text-2xl mb-2">4️⃣</div>
                            <h3 className="font-medium text-blue-900 dark:text-blue-100 mb-1">View Results</h3>
                            <p className="text-sm text-blue-700 dark:text-blue-300">
                                See the calculated rankings and top three candidates
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}