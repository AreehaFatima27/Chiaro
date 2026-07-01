<!DOCTYPE html>
<html>
<head>
    <title>My Skills - Chiaro</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #FBF7F2;
            color: #2A2422;
            margin: 0;
            line-height: 1.6;
        }
        .nav {
            background: #fff;
            border-bottom: 1px solid #D9D3CB;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav a { color: #2A2422; text-decoration: none; margin-left: 1.5rem; }
        .nav-brand { font-weight: 600; color: #B85042; font-size: 1.2rem; }
        .logout-btn {
            background: none;
            border: 1px solid #D9D3CB;
            padding: 0.4rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-family: inherit;
            color: #2A2422;
        }
        .container { max-width: 900px; margin: 2rem auto; padding: 0 2rem; }
        h1 { font-size: 1.8rem; margin-bottom: 0.3rem; }
        .subtitle { color: #5C544F; margin-bottom: 2rem; }
        .card {
            background: #fff;
            border: 1px solid #D9D3CB;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        h2 { font-size: 1.2rem; margin: 0 0 1rem; }
        .skill-count {
            font-size: 0.9rem;
            color: #5C544F;
            font-weight: normal;
        }
        .skill-count.at-limit {
            color: #A04545;
            font-weight: 600;
        }
        .my-skill {
            display: inline-flex;
            align-items: center;
            background: #DCEEDB;
            color: #2D5B2C;
            padding: 0.35rem 0.7rem 0.35rem 0.9rem;
            border-radius: 20px;
            margin: 0.2rem 0.3rem 0.2rem 0;
            font-size: 0.9rem;
        }
        .my-skill-level {
            font-size: 0.75rem;
            color: #5C7A5C;
            margin-left: 0.4rem;
        }
        .remove-btn {
            background: none;
            border: none;
            color: #2D5B2C;
            cursor: pointer;
            margin-left: 0.5rem;
            font-size: 1.1rem;
            padding: 0 0.2rem;
            line-height: 1;
        }
        .remove-btn:hover { color: #A04545; }
        .empty-skills {
            color: #5C544F;
            font-style: italic;
            padding: 1rem 0;
        }
        .category {
            margin-bottom: 1.5rem;
        }
        .category-name {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #5C544F;
            margin-bottom: 0.6rem;
            font-weight: 600;
        }
        .skill-badge-available {
            display: inline-block;
            background: #F3EEE6;
            color: #2A2422;
            padding: 0.25rem 0.7rem;
            border-radius: 12px;
            margin: 0.15rem 0.2rem 0.15rem 0;
            font-size: 0.85rem;
        }
        .alert {
            background: #DCEEDB;
            color: #2D5B2C;
            padding: 0.7rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .alert-error { background: #F5DDDD; color: #7A2D2D; }
        .alert-warning {
            background: #FAEEDA;
            color: #7A4E1F;
            padding: 0.7rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .proficiency-help {
            background: #F3EEE6;
            padding: 0.7rem 0.9rem;
            border-radius: 6px;
            margin-bottom: 0.8rem;
            font-size: 0.85rem;
        }
        .proficiency-help-title {
            font-weight: 600;
            margin-bottom: 0.3rem;
            color: #2A2422;
        }
        .proficiency-help-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .proficiency-help-list li {
            margin-bottom: 0.2rem;
            color: #5C544F;
        }
        .proficiency-help-list strong {
            color: #2A2422;
        }
        .at-limit-overlay {
            background: #FAEEDA;
            padding: 1rem;
            border-radius: 6px;
            border-left: 3px solid #C97B3F;
            color: #7A4E1F;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <nav class="nav">
        <span class="nav-brand">Chiaro</span>
        <div>
            <a href="/dashboard">Dashboard</a>
            <a href="/skills">My Skills</a>
            <a href="{{ route('profile') }}">My Profile</a>
            <a href="{{ route('applications.mine') }}">My Applications</a>
            <a href="{{ route('upgrade') }}">Upgrade</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <h1>My Skills</h1>
        <p class="subtitle">Add skills you have. The more accurate, the better your matches.</p>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error){{ $error }}<br>@endforeach
            </div>
        @endif

        {{-- Current skills --}}
        <div class="card">
            <h2>
                Your skills
                <span class="skill-count {{ count($userSkills) >= $maxSkills ? 'at-limit' : '' }}">
                    ({{ count($userSkills) }} of {{ $maxSkills }})
                </span>
            </h2>

            @if (count($userSkills) === 0)
                <p class="empty-skills">You have not added any skills yet. Add your first one below.</p>
            @else
                @foreach ($userSkills as $skill)
                    <span class="my-skill">
                        {{ $skill->skill_name }}
                        <span class="my-skill-level">{{ $skill->proficiency_level }}</span>
                        <form method="POST" action="{{ route('skills.remove') }}" style="display:inline;">
                            @csrf
                            <input type="hidden" name="skill_id" value="{{ $skill->skill_id }}">
                            <button type="submit" class="remove-btn" title="Remove">×</button>
                        </form>
                    </span>
                @endforeach
            @endif
        </div>

        {{-- Add new skill --}}
        <div class="card">
            <h2>Add a skill</h2>

            @if (count($userSkills) >= $maxSkills)
                {{-- At limit, show locked state --}}
                <div class="at-limit-overlay">
                    <strong>You have reached the {{ $maxSkills }}-skill limit.</strong>
                    <br>
                    Remove a skill above before adding a new one. Keeping your skill list focused gives recruiters a clearer picture of what you do best.
                </div>
            @else
                {{-- Proficiency level help text --}}
                <div class="proficiency-help">
                    <div class="proficiency-help-title">What do the proficiency levels mean?</div>
                    <ul class="proficiency-help-list">
                        <li><strong>Beginner:</strong> You know the basics. You have used it in tutorials or small projects.</li>
                        <li><strong>Intermediate:</strong> You can use it independently. You have built real things with it.</li>
                        <li><strong>Advanced:</strong> You can teach others. You have years of experience or have led projects using it.</li>
                    </ul>
                </div>

                <form method="POST" action="{{ route('skills.add') }}" id="add-skill-form">
                    @csrf
                    <input type="hidden" name="skill_id" id="selected-skill-id" required>

                    <div style="position: relative; margin-bottom: 0.6rem;">
                        <input
                            type="text"
                            id="skill-search"
                            placeholder="Type to search and select a skill..."
                            autocomplete="off"
                            style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid #D9D3CB; border-radius: 6px; font-family: inherit; font-size: 0.95rem; box-sizing: border-box;"
                        >
                        <div id="skill-results" style="display: none; position: absolute; top: 100%; left: 0; right: 0; max-height: 240px; overflow-y: auto; background: #fff; border: 1px solid #D9D3CB; border-radius: 6px; margin-top: 4px; z-index: 10; box-shadow: 0 4px 12px rgba(0,0,0,0.08);"></div>
                    </div>

                    <div id="selected-skill-display" style="display: none; padding: 0.5rem 0.8rem; background: #DCEEDB; color: #2D5B2C; border-radius: 6px; margin-bottom: 0.6rem; font-size: 0.9rem;">
                        Selected: <strong id="selected-skill-name"></strong>
                        <button type="button" id="clear-selection" style="float: right; background: none; border: none; color: #2D5B2C; cursor: pointer; font-size: 1.1rem; line-height: 1;">×</button>
                    </div>

                    <div style="display: flex; gap: 0.6rem;">
                        <select name="proficiency_level" required style="flex: 1; padding: 0.6rem 0.8rem; border: 1px solid #D9D3CB; border-radius: 6px; font-family: inherit;">
                            <option value="Beginner">Beginner</option>
                            <option value="Intermediate" selected>Intermediate</option>
                            <option value="Advanced">Advanced</option>
                        </select>
                        <button type="submit" style="background: #B85042; color: #fff; padding: 0.6rem 1.5rem; border: none; border-radius: 6px; font-family: inherit; font-weight: 500; cursor: pointer;">Add</button>
                    </div>
                </form>

                <script>
                    (function() {
                        const allSkills = [
                            @foreach ($skillsByCategory as $category => $skills)
                                @foreach ($skills as $skill)
                                    @if (!in_array($skill->skill_id, $userSkillIds))
                                        { id: {{ $skill->skill_id }}, name: "{{ addslashes($skill->skill_name) }}", category: "{{ addslashes($category) }}" },
                                    @endif
                                @endforeach
                            @endforeach
                        ];

                        const search = document.getElementById('skill-search');
                        const results = document.getElementById('skill-results');
                        const selectedDisplay = document.getElementById('selected-skill-display');
                        const selectedName = document.getElementById('selected-skill-name');
                        const selectedId = document.getElementById('selected-skill-id');
                        const clearBtn = document.getElementById('clear-selection');

                        function renderResults(term) {
                            term = (term || '').toLowerCase().trim();

                            let matches;
                            if (term === '') {
                                matches = allSkills.slice(0, 30);
                            } else {
                                matches = allSkills.filter(s =>
                                    s.name.toLowerCase().includes(term) ||
                                    s.category.toLowerCase().includes(term)
                                );
                            }

                            if (matches.length === 0) {
                                results.innerHTML = '<div style="padding: 0.8rem; color: #5C544F; font-style: italic;">No matches found</div>';
                                results.style.display = 'block';
                                return;
                            }

                            const byCategory = {};
                            matches.forEach(s => {
                                if (!byCategory[s.category]) byCategory[s.category] = [];
                                byCategory[s.category].push(s);
                            });

                            let html = '';
                            for (const cat in byCategory) {
                                html += '<div style="padding: 0.4rem 0.8rem; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #B85042; font-weight: 600; background: #F3EEE6;">' + cat + '</div>';
                                byCategory[cat].forEach(s => {
                                    html += '<div class="skill-option" data-id="' + s.id + '" data-name="' + s.name + '" style="padding: 0.6rem 0.8rem; cursor: pointer; border-bottom: 1px solid #F3EEE6;">' + s.name + '</div>';
                                });
                            }
                            results.innerHTML = html;
                            results.style.display = 'block';
                        }

                        results.addEventListener('mousedown', function(e) {
                            const opt = e.target.closest('.skill-option');
                            if (!opt) return;
                            e.preventDefault();

                            selectedId.value = opt.dataset.id;
                            selectedName.textContent = opt.dataset.name;
                            selectedDisplay.style.display = 'block';
                            search.value = '';
                            results.style.display = 'none';
                        });

                        results.addEventListener('mouseover', function(e) {
                            const opt = e.target.closest('.skill-option');
                            if (opt) opt.style.background = '#FBF7F2';
                        });
                        results.addEventListener('mouseout', function(e) {
                            const opt = e.target.closest('.skill-option');
                            if (opt) opt.style.background = '#fff';
                        });

                        search.addEventListener('focus', function() { renderResults(this.value); });
                        search.addEventListener('input', function() { renderResults(this.value); });
                        search.addEventListener('blur', function() {
                            setTimeout(function() { results.style.display = 'none'; }, 250);
                        });

                        clearBtn.addEventListener('click', function() {
                            selectedId.value = '';
                            selectedDisplay.style.display = 'none';
                            search.focus();
                        });

                        document.getElementById('add-skill-form').addEventListener('submit', function(e) {
                            if (!selectedId.value) {
                                e.preventDefault();
                                alert('Please select a skill first.');
                            }
                        });
                    })();
                </script>
            @endif
        </div>

        {{-- Browse skills by category --}}
        <div class="card">
            <h2>All available skills</h2>
            @foreach ($skillsByCategory as $category => $skills)
                <div class="category">
                    <div class="category-name">{{ $category }}</div>
                    @foreach ($skills as $skill)
                        <span class="skill-badge-available">{{ $skill->skill_name }}</span>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>