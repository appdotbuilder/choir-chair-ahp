import React, { useState } from 'react';
import { Head, Link, usePage, router } from '@inertiajs/react';
import { type SharedData } from '@/types';

interface Candidate {
    id: number;
    name: string;
    description: string;
}

interface Criterion {
    id: number;
    name: string;
    description: string;
}

interface Result {
    id: number;
    name: string;
    description: string;
    score: number;
}

interface AhpScale {
    value: number;
    label: string;
    description: string;
}

interface Props {
    candidates: Candidate[];
    criteria: Criterion[];
    results: Result[];
    ahpScale: AhpScale[];
    userEvaluations?: Record<string, unknown>;
    userCriteriaComparisons?: Record<string, unknown>;
    [key: string]: unknown;
}

export default function Welcome({
    candidates = [],
    criteria = [],
    results = [],
    ahpScale = [],
}: Props) {
    const { auth } = usePage<SharedData>().props;
    
    // Check for tab parameter in URL
    const urlParams = new URLSearchParams(window.location.search);
    const tabFromUrl = urlParams.get('tab');
    const [activeTab, setActiveTab] = useState(
        tabFromUrl && ['overview', 'candidates', 'evaluate', 'results'].includes(tabFromUrl) 
            ? tabFromUrl 
            : 'overview'
    );
    const [comparisonData, setComparisonData] = useState({
        criterion_id: '',
        candidate_a_id: '',
        candidate_b_id: '',
        comparison_value: '1',
    });

    const handleEvaluationSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        if (!auth.user) return;

        router.post(route('evaluations.store'), comparisonData, {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                setComparisonData({
                    criterion_id: '',
                    candidate_a_id: '',
                    candidate_b_id: '',
                    comparison_value: '1',
                });
            },
        });
    };

    const getScaleDescription = (value: string) => {
        const scale = ahpScale.find(s => s.value.toString() === value);
        return scale ? scale.description : '';
    };

    const getTopThree = () => {
        return results.slice(0, 3);
    };

    return (
        <>
            <Head title="🎼 Choir Chairperson Selection - AHP Decision Support">
                <link rel="preconnect" href="https://fonts.bunny.net" />
                <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
            </Head>
            <div className="flex min-h-screen flex-col bg-gradient-to-br from-purple-50 to-blue-50 text-gray-900 dark:from-gray-900 dark:to-gray-800 dark:text-gray-100">
                {/* Header */}
                <header className="bg-white shadow-sm dark:bg-gray-800">
                    <div className="container mx-auto px-4 py-4">
                        <div className="flex items-center justify-between">
                            <div className="flex items-center space-x-3">
                                <div className="text-3xl">🎼</div>
                                <div>
                                    <h1 className="text-xl font-bold text-purple-600 dark:text-purple-400">
                                        Choir Chairperson Selection
                                    </h1>
                                    <p className="text-sm text-gray-600 dark:text-gray-400">
                                        AHP Decision Support System
                                    </p>
                                </div>
                            </div>
                            <nav className="flex items-center space-x-4">
                                {auth.user ? (
                                    <div className="flex items-center space-x-4">
                                        <span className="text-sm text-gray-600 dark:text-gray-400">
                                            Welcome, {auth.user.name}
                                        </span>
                                        <Link
                                            href={route('dashboard')}
                                            className="rounded-lg bg-purple-600 px-4 py-2 text-sm text-white hover:bg-purple-700 transition-colors"
                                        >
                                            Dashboard
                                        </Link>
                                    </div>
                                ) : (
                                    <>
                                        <Link
                                            href={route('login')}
                                            className="rounded-lg border border-purple-600 px-4 py-2 text-sm text-purple-600 hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-colors"
                                        >
                                            Log in
                                        </Link>
                                        <Link
                                            href={route('register')}
                                            className="rounded-lg bg-purple-600 px-4 py-2 text-sm text-white hover:bg-purple-700 transition-colors"
                                        >
                                            Register
                                        </Link>
                                    </>
                                )}
                            </nav>
                        </div>
                    </div>
                </header>

                <main className="flex-1 container mx-auto px-4 py-8">
                    {/* Tab Navigation */}
                    <div className="mb-8">
                        <div className="border-b border-gray-200 dark:border-gray-700">
                            <nav className="-mb-px flex space-x-8">
                                {[
                                    { id: 'overview', label: '📊 Overview', icon: '📊' },
                                    { id: 'candidates', label: '👥 Candidates', icon: '👥' },
                                    { id: 'evaluate', label: '⚖️ Evaluate', icon: '⚖️' },
                                    { id: 'results', label: '🏆 Results', icon: '🏆' },
                                ].map((tab) => (
                                    <button
                                        key={tab.id}
                                        onClick={() => setActiveTab(tab.id)}
                                        className={`whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors ${
                                            activeTab === tab.id
                                                ? 'border-purple-500 text-purple-600 dark:text-purple-400'
                                                : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'
                                        }`}
                                    >
                                        {tab.label}
                                    </button>
                                ))}
                            </nav>
                        </div>
                    </div>

                    {/* Tab Content */}
                    {activeTab === 'overview' && (
                        <div className="space-y-8">
                            <div className="text-center">
                                <h2 className="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                                    🎵 Student Choir Chairperson Selection
                                </h2>
                                <p className="text-lg text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                                    Use the Analytical Hierarchy Process (AHP) to make data-driven decisions 
                                    in selecting the best candidate for choir chairperson. Compare candidates 
                                    across multiple criteria and get objective rankings.
                                </p>
                            </div>

                            <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                                <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                                    <div className="flex items-center mb-4">
                                        <div className="text-2xl mr-3">📊</div>
                                        <h3 className="text-lg font-semibold">AHP Analysis</h3>
                                    </div>
                                    <p className="text-gray-600 dark:text-gray-400">
                                        Structured decision-making using pairwise comparisons and mathematical analysis.
                                    </p>
                                </div>

                                <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                                    <div className="flex items-center mb-4">
                                        <div className="text-2xl mr-3">⚖️</div>
                                        <h3 className="text-lg font-semibold">Fair Evaluation</h3>
                                    </div>
                                    <p className="text-gray-600 dark:text-gray-400">
                                        Objective scoring based on predefined criteria like communication skills and experience.
                                    </p>
                                </div>

                                <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                                    <div className="flex items-center mb-4">
                                        <div className="text-2xl mr-3">🏆</div>
                                        <h3 className="text-lg font-semibold">Top 3 Rankings</h3>
                                    </div>
                                    <p className="text-gray-600 dark:text-gray-400">
                                        Get a clear ranking of the top three candidates for easy decision-making.
                                    </p>
                                </div>
                            </div>

                            {/* Quick Stats */}
                            <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                                <h3 className="text-lg font-semibold mb-4">📈 Current Status</h3>
                                <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
                                    <div className="text-center">
                                        <div className="text-2xl font-bold text-purple-600 dark:text-purple-400">
                                            {candidates.length}
                                        </div>
                                        <div className="text-sm text-gray-600 dark:text-gray-400">Candidates</div>
                                    </div>
                                    <div className="text-center">
                                        <div className="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                            {criteria.length}
                                        </div>
                                        <div className="text-sm text-gray-600 dark:text-gray-400">Criteria</div>
                                    </div>
                                    <div className="text-center">
                                        <div className="text-2xl font-bold text-green-600 dark:text-green-400">
                                            {results.length}
                                        </div>
                                        <div className="text-sm text-gray-600 dark:text-gray-400">Ranked</div>
                                    </div>
                                    <div className="text-center">
                                        <div className="text-2xl font-bold text-orange-600 dark:text-orange-400">
                                            {getTopThree().length}
                                        </div>
                                        <div className="text-sm text-gray-600 dark:text-gray-400">Top Picks</div>
                                    </div>
                                </div>
                            </div>

                            {!auth.user && (
                                <div className="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-6 text-center">
                                    <h3 className="text-lg font-semibold text-purple-900 dark:text-purple-100 mb-2">
                                        🔐 Login Required
                                    </h3>
                                    <p className="text-purple-700 dark:text-purple-300 mb-4">
                                        Please log in to participate in the evaluation process and submit your comparisons.
                                    </p>
                                    <div className="space-x-4">
                                        <Link
                                            href={route('login')}
                                            className="inline-block rounded-lg bg-purple-600 px-6 py-2 text-white hover:bg-purple-700 transition-colors"
                                        >
                                            Login
                                        </Link>
                                        <Link
                                            href={route('register')}
                                            className="inline-block rounded-lg border border-purple-600 px-6 py-2 text-purple-600 hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-colors"
                                        >
                                            Register
                                        </Link>
                                    </div>
                                </div>
                            )}
                        </div>
                    )}

                    {activeTab === 'candidates' && (
                        <div>
                            <h2 className="text-2xl font-bold mb-6">👥 Candidates</h2>
                            <div className="grid gap-6">
                                {candidates.map((candidate) => (
                                    <div key={candidate.id} className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                                        <h3 className="text-lg font-semibold mb-2">{candidate.name}</h3>
                                        <p className="text-gray-600 dark:text-gray-400">{candidate.description}</p>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    {activeTab === 'evaluate' && (
                        <div>
                            <h2 className="text-2xl font-bold mb-6">⚖️ Evaluation</h2>
                            
                            {!auth.user ? (
                                <div className="bg-yellow-50 dark:bg-yellow-900/20 rounded-lg p-6 text-center">
                                    <h3 className="text-lg font-semibold text-yellow-900 dark:text-yellow-100 mb-2">
                                        🔐 Authentication Required
                                    </h3>
                                    <p className="text-yellow-700 dark:text-yellow-300 mb-4">
                                        Please log in to participate in the evaluation process.
                                    </p>
                                    <Link
                                        href={route('login')}
                                        className="inline-block rounded-lg bg-yellow-600 px-6 py-2 text-white hover:bg-yellow-700 transition-colors"
                                    >
                                        Login to Evaluate
                                    </Link>
                                </div>
                            ) : (
                                <div className="space-y-8">
                                    {/* Evaluation Criteria */}
                                    <div>
                                        <h3 className="text-lg font-semibold mb-4">📋 Evaluation Criteria</h3>
                                        <div className="grid gap-4">
                                            {criteria.map((criterion) => (
                                                <div key={criterion.id} className="bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm">
                                                    <h4 className="font-medium">{criterion.name}</h4>
                                                    <p className="text-sm text-gray-600 dark:text-gray-400">{criterion.description}</p>
                                                </div>
                                            ))}
                                        </div>
                                    </div>

                                    {/* Pairwise Comparison Form */}
                                    <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                                        <h3 className="text-lg font-semibold mb-4">🔄 Pairwise Comparison</h3>
                                        <form onSubmit={handleEvaluationSubmit} className="space-y-4">
                                            <div className="grid md:grid-cols-3 gap-4">
                                                <div>
                                                    <label className="block text-sm font-medium mb-2">Criterion</label>
                                                    <select
                                                        value={comparisonData.criterion_id}
                                                        onChange={(e) => setComparisonData(prev => ({
                                                            ...prev,
                                                            criterion_id: e.target.value
                                                        }))}
                                                        className="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2"
                                                        required
                                                    >
                                                        <option value="">Select criterion...</option>
                                                        {criteria.map((criterion) => (
                                                            <option key={criterion.id} value={criterion.id}>
                                                                {criterion.name}
                                                            </option>
                                                        ))}
                                                    </select>
                                                </div>

                                                <div>
                                                    <label className="block text-sm font-medium mb-2">First Candidate</label>
                                                    <select
                                                        value={comparisonData.candidate_a_id}
                                                        onChange={(e) => setComparisonData(prev => ({
                                                            ...prev,
                                                            candidate_a_id: e.target.value
                                                        }))}
                                                        className="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2"
                                                        required
                                                    >
                                                        <option value="">Select candidate...</option>
                                                        {candidates.map((candidate) => (
                                                            <option key={candidate.id} value={candidate.id}>
                                                                {candidate.name}
                                                            </option>
                                                        ))}
                                                    </select>
                                                </div>

                                                <div>
                                                    <label className="block text-sm font-medium mb-2">Second Candidate</label>
                                                    <select
                                                        value={comparisonData.candidate_b_id}
                                                        onChange={(e) => setComparisonData(prev => ({
                                                            ...prev,
                                                            candidate_b_id: e.target.value
                                                        }))}
                                                        className="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2"
                                                        required
                                                    >
                                                        <option value="">Select candidate...</option>
                                                        {candidates.map((candidate) => (
                                                            <option key={candidate.id} value={candidate.id}>
                                                                {candidate.name}
                                                            </option>
                                                        ))}
                                                    </select>
                                                </div>
                                            </div>

                                            <div>
                                                <label className="block text-sm font-medium mb-2">
                                                    Comparison Value ({comparisonData.comparison_value})
                                                </label>
                                                <input
                                                    type="range"
                                                    min="1"
                                                    max="9"
                                                    step="1"
                                                    value={comparisonData.comparison_value}
                                                    onChange={(e) => setComparisonData(prev => ({
                                                        ...prev,
                                                        comparison_value: e.target.value
                                                    }))}
                                                    className="w-full"
                                                />
                                                <div className="flex justify-between text-xs text-gray-500 mt-1">
                                                    <span>Equal (1)</span>
                                                    <span>Moderate (3)</span>
                                                    <span>Strong (5)</span>
                                                    <span>Very Strong (7)</span>
                                                    <span>Extreme (9)</span>
                                                </div>
                                                {comparisonData.comparison_value && (
                                                    <p className="text-sm text-gray-600 dark:text-gray-400 mt-2">
                                                        {getScaleDescription(comparisonData.comparison_value)}
                                                    </p>
                                                )}
                                            </div>

                                            <button
                                                type="submit"
                                                className="w-full bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-4 rounded-lg transition-colors"
                                            >
                                                💾 Save Comparison
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            )}
                        </div>
                    )}

                    {activeTab === 'results' && (
                        <div>
                            <h2 className="text-2xl font-bold mb-6">🏆 Results</h2>
                            
                            {results.length === 0 ? (
                                <div className="bg-gray-50 dark:bg-gray-800 rounded-lg p-8 text-center">
                                    <div className="text-4xl mb-4">📊</div>
                                    <h3 className="text-lg font-semibold mb-2">No Results Yet</h3>
                                    <p className="text-gray-600 dark:text-gray-400">
                                        Complete some evaluations to see the ranking results.
                                    </p>
                                </div>
                            ) : (
                                <div className="space-y-6">
                                    {/* Top 3 Candidates */}
                                    <div className="bg-gradient-to-r from-yellow-50 to-orange-50 dark:from-yellow-900/20 dark:to-orange-900/20 rounded-lg p-6">
                                        <h3 className="text-lg font-semibold mb-4 flex items-center">
                                            <span className="text-2xl mr-2">🥇</span>
                                            Top 3 Candidates
                                        </h3>
                                        <div className="grid gap-4">
                                            {getTopThree().map((result, index) => (
                                                <div key={result.id} className="flex items-center bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm">
                                                    <div className="text-2xl mr-4">
                                                        {index === 0 ? '🥇' : index === 1 ? '🥈' : '🥉'}
                                                    </div>
                                                    <div className="flex-1">
                                                        <h4 className="font-semibold">{result.name}</h4>
                                                        <p className="text-sm text-gray-600 dark:text-gray-400">{result.description}</p>
                                                    </div>
                                                    <div className="text-right">
                                                        <div className="text-lg font-bold text-purple-600 dark:text-purple-400">
                                                            {(result.score * 100).toFixed(1)}%
                                                        </div>
                                                        <div className="text-sm text-gray-500">Score</div>
                                                    </div>
                                                </div>
                                            ))}
                                        </div>
                                    </div>

                                    {/* All Results */}
                                    <div className="bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden">
                                        <div className="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                                            <h3 className="text-lg font-semibold">📈 Complete Rankings</h3>
                                        </div>
                                        <div className="divide-y divide-gray-200 dark:divide-gray-700">
                                            {results.map((result, index) => (
                                                <div key={result.id} className="px-6 py-4 flex items-center">
                                                    <div className="w-8 text-center font-bold text-gray-400">
                                                        #{index + 1}
                                                    </div>
                                                    <div className="flex-1 ml-4">
                                                        <h4 className="font-medium">{result.name}</h4>
                                                        <p className="text-sm text-gray-600 dark:text-gray-400">{result.description}</p>
                                                    </div>
                                                    <div className="text-right">
                                                        <div className="font-semibold text-purple-600 dark:text-purple-400">
                                                            {(result.score * 100).toFixed(1)}%
                                                        </div>
                                                        <div className="w-32 bg-gray-200 dark:bg-gray-700 rounded-full h-2 mt-1">
                                                            <div
                                                                className="bg-purple-600 h-2 rounded-full"
                                                                style={{ width: `${result.score * 100}%` }}
                                                            ></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                </div>
                            )}
                        </div>
                    )}
                </main>

                <footer className="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 py-6">
                    <div className="container mx-auto px-4 text-center text-sm text-gray-600 dark:text-gray-400">
                        <p>
                            Built with ❤️ using Analytical Hierarchy Process (AHP) methodology •{' '}
                            <a
                                href="https://app.build"
                                target="_blank"
                                className="font-medium text-purple-600 hover:text-purple-700 dark:text-purple-400 dark:hover:text-purple-300"
                            >
                                Powered by app.build
                            </a>
                        </p>
                    </div>
                </footer>
            </div>
        </>
    );
}