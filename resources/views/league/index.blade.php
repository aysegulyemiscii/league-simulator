<!DOCTYPE html>
<html>
<head>
    <title>League Simulation</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f5f6fa;
            padding: 40px;
        }

        h1 {
            margin-bottom: 20px;
            text-align:center;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        th {
            background: #2f3640;
            color: #fff;
            padding: 12px;
            text-align: center;
            font-weight: 600;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f1f2f6;
        }

        td:first-child {
            text-align: left;
            font-weight: 500;
        }

        .actions {
            margin-top: 20px;
        }

        button {
            padding: 10px 18px;
            margin-right: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
        }

        button.primary {
            background: #0984e3;
            color: white;
        }

        button.secondary {
            background: #00b894;
            color: white;
        }

        button.danger {
            background: #d63031;
            color: white;
        }

        button:hover {
            opacity: 0.9;
        }

        .buttons{
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top:20px;
        }

        .placeholder {
            background: #fff;
            border: 1px dashed #ccc;
            padding: 30px;
            text-align: center;
            color: #777;
        }

        .layout-main {
            margin-bottom: 30px;
        }

        .layout-bottom {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        @media (max-width: 1024px) {
            .layout-bottom {
                grid-template-columns: 1fr;
            }
        }

        .spinner-overlay {
            position: fixed;
            inset: 0;
            background: rgba(245,246,250,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999;
        }

        .spinner {
            width: 48px;
            height: 48px;
            border: 4px solid #dcdde1;
            border-top-color: #0984e3;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>

</head>
<body>

<div id="app">
    <div v-if="loading" class="spinner-overlay">
        <div class="spinner"></div>
    </div>

    <div v-if="!loading">
        <h1>Simulation</h1>
        <div class="layout-main box">
            <table>
                <thead>
                    <tr>
                        <th>Team</th>
                        <th>P</th>
                        <th>W</th>
                        <th>D</th>
                        <th>L</th>
                        <th>GD</th>
                        <th>Pts</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="!hasPlayed">
                        <td colspan="7" style="text-align:center; color:#777;">
                            No matches played yet
                        </td>
                    </tr>
                    <tr v-else v-for="team in standings" :key="team.teamId">
                        <td>@{{ team.team }}</td>
                        <td>@{{ team.played }}</td>
                        <td>@{{ team.won }}</td>
                        <td>@{{ team.draw }}</td>
                        <td>@{{ team.lost }}</td>
                        <td>@{{ team.goalDifference }}</td>
                        <td>@{{ team.points }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="layout-bottom" v-if="hasPlayed">
            <div class="box">
            <table v-if="Object.keys(weeklyResults).length">
                    <thead>
                        <tr>
                            <th>Week</th>
                            <th>Home</th>
                            <th>Score</th>
                            <th>Away</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-for="(matches, week) in weeklyResults" :key="week">
                            <tr v-for="match in matches" :key="match.id">
                                <td>Week @{{ week }}</td>
                                <td>@{{ match.home_team.name }}</td>
                                <td><strong>@{{ match.home_score }} - @{{ match.away_score }}</strong></td>
                                <td>@{{ match.away_team.name }}</td>
                            </tr>
                        </template>
                    </tbody>
                </table>
                <div v-else class="placeholder">
                    No matches played yet
                </div>
            </div>
            <div class="box">
                <table>
                    <thead>
                        <tr>
                            <th>Team</th>
                            <th>Points</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="probabilities.length === 0">
                            <td colspan="3" style="text-align:center; color:#777;">
                                No prediction data yet
                            </td>
                        </tr>
                        <tr v-else v-for="item in probabilities" :key="item.teamId">
                            <td>@{{ item.team }}</td>
                            <td>@{{ item.points }}</td>
                            <td>@{{ item.probability }}%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="buttons">
            <button :disabled="loading" class="primary" @click="playAll">Play All Weeks</button>
            <button :disabled="loading" class="secondary" @click="playNextWeek">Play Next Week</button>
            <button :disabled="loading" v-if="hasPlayed" class="danger" @click="reset">Reset Data</button>
        </div>
    </div>
</div>

<script>
const { createApp } = Vue;

createApp({
    data() {
        return {
            standings: [],
            weeklyResults: {},
            probabilities: [],
            hasPlayed: false,
            loading: false
        }
    },
    mounted() {
        this.refreshUI();
    },
    methods: {
        async withLoading(fn) {
            this.loading = true;
            try {
                await fn();
            } finally {
                this.loading = false;
            }
        },
        async loadStandings() {
            const res = await fetch('/api/league/standings');
            const json = await res.json();
            this.standings = json.data;
            this.hasPlayed = this.standings.some(t => t.played > 0);
                    
            if (this.hasPlayed) {
                await this.loadProbabilities();
            }
        },
        async loadWeeklyResults() {
            const res = await fetch('/api/league/weekly-results');
            const json = await res.json();
            this.weeklyResults = json.data;
        },
        async loadProbabilities() {
            if (!this.hasPlayed) {
                this.probabilities = [];
                return;
            }
            const res = await fetch('/api/league/championship-probabilities');
            const json  =await res.json();
            this.probabilities = json.data;
        },
        async playNextWeek() {
            await this.withLoading(async () => {
                await fetch('/api/league/play-next-week', { method: 'POST' });
                await this.refreshUI();
            });
        },
        async playAll() {
            await this.withLoading(async () => {
                await fetch('/api/league/play-all', { method: 'POST' });
                await this.refreshUI();
            });
        },
        async reset() {
            await this.withLoading(async () => {
                await fetch('/api/league/reset', { method: 'POST' });
                await this.refreshUI();
            });
        },
        async refreshUI() {
            await this.loadStandings();
            await this.loadWeeklyResults();
            await this.loadProbabilities();
        }
    }
}).mount('#app');
</script>

</body>
</html>
