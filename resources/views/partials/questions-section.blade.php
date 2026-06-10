@if ($questionsByPilar->isEmpty())
    <div class="card" style="padding: 24px; text-align: center; color: #64748b;">
        <p>Belum ada pertanyaan untuk role ini.</p>
    </div>
@else
    @foreach ($questionsByPilar as $pilar => $questions)
        <div class="pilar-section" style="margin-bottom: 32px;">
            <h3 class="section-title" style="font-size: 18px; margin-bottom: 16px; color: #4f46e5;">
                {{ $pilarLabels[$pilar] ?? $pilar }}
                <span style="font-size: 12px; color: #94a3b8; font-weight: 500; margin-left: 8px;">({{ $pilar }})</span>
            </h3>

            @foreach ($questions as $question)
                <div class="card question-card">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                        <span style="font-size: 11px; font-weight: 600; color: #4f46e5; background: #eef2ff; padding: 2px 8px; border-radius: 4px;">{{ $question->code }}</span>
                    </div>
                    <h3 class="question-text">{{ $question->pertanyaan_id }}</h3>
                    <p style="font-size: 13px; color: #94a3b8; margin: 0 0 16px 0;">{{ $question->pertanyaan_en }}</p>
                    @if (($targetRole ?? '') === 'owner' && $pilar === 'INS')
                        <div class="likert-scale">
                            <label class="likert-option">
                                <span class="likert-label">Tidak</span>
                                <input type="radio" name="answers[{{ $question->id_question }}]" value="1" class="likert-radio" required>
                                <span class="likert-circle"></span>
                            </label>
                            <label class="likert-option">
                                <span class="likert-label">Dalam Proses</span>
                                <input type="radio" name="answers[{{ $question->id_question }}]" value="2" class="likert-radio">
                                <span class="likert-circle"></span>
                            </label>
                            <label class="likert-option">
                                <span class="likert-label">Iya</span>
                                <input type="radio" name="answers[{{ $question->id_question }}]" value="3" class="likert-radio">
                                <span class="likert-circle"></span>
                            </label>
                        </div>
                    @else
                        <div class="likert-scale">
                            <label class="likert-option">
                                <span class="likert-label">Sangat Tidak Setuju</span>
                                <input type="radio" name="answers[{{ $question->id_question }}]" value="1" class="likert-radio" required>
                                <span class="likert-circle"></span>
                            </label>
                            <label class="likert-option">
                                <span class="likert-label">Tidak Setuju</span>
                                <input type="radio" name="answers[{{ $question->id_question }}]" value="2" class="likert-radio">
                                <span class="likert-circle"></span>
                            </label>
                            <label class="likert-option">
                                <span class="likert-label">Cukup</span>
                                <input type="radio" name="answers[{{ $question->id_question }}]" value="3" class="likert-radio">
                                <span class="likert-circle"></span>
                            </label>
                            <label class="likert-option">
                                <span class="likert-label">Setuju</span>
                                <input type="radio" name="answers[{{ $question->id_question }}]" value="4" class="likert-radio">
                                <span class="likert-circle"></span>
                            </label>
                            <label class="likert-option">
                                <span class="likert-label">Sangat Setuju</span>
                                <input type="radio" name="answers[{{ $question->id_question }}]" value="5" class="likert-radio">
                                <span class="likert-circle"></span>
                            </label>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endforeach
@endif
