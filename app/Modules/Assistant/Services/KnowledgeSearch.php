<?php

namespace App\Modules\Assistant\Services;

use App\Models\User;
use App\Modules\Assistant\Models\KnowledgeDocument;
use Illuminate\Support\Collection;
use Throwable;

/**
 * RAG tối giản trên MySQL/MariaDB: FULLTEXT trước, LIKE dự phòng. Chỉ tài liệu đã duyệt,
 * lọc theo quyền (access_level). Không cần vector database.
 */
class KnowledgeSearch
{
    /** @return Collection<int, KnowledgeDocument> */
    public function search(string $query, User $user, ?int $limit = null): Collection
    {
        $limit ??= (int) config('assistant.knowledge_results');
        $terms = $this->terms($query);
        if (! $terms) {
            return collect();
        }

        $levels = $user->isDoctor() ? ['all', 'doctor'] : ['all'];
        $base = fn () => KnowledgeDocument::query()->where('status', 'approved')->whereIn('access_level', $levels);

        try {
            $results = $base()
                ->whereFullText(['title', 'content'], implode(' ', $terms))
                ->limit($limit)
                ->get();
            if ($results->isNotEmpty()) {
                return $results;
            }
        } catch (Throwable) {
            // Engine không hỗ trợ FULLTEXT (hoặc từ quá ngắn): dùng LIKE.
        }

        // Dự phòng: xếp hạng theo số từ khóa khớp.
        $candidates = $base()
            ->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $like = '%'.addcslashes($term, '%_\\').'%';
                    $q->orWhere('title', 'like', $like)->orWhere('content', 'like', $like);
                }
            })
            ->limit(30)
            ->get();

        return $candidates
            ->sortByDesc(function (KnowledgeDocument $doc) use ($terms) {
                $haystack = mb_strtolower($doc->title.' '.$doc->content);
                $title = mb_strtolower($doc->title);

                return collect($terms)->sum(fn ($t) => (str_contains($title, $t) ? 3 : 0) + (str_contains($haystack, $t) ? 1 : 0));
            })
            ->take($limit)
            ->values();
    }

    /** @return array<int, string> */
    private function terms(string $query): array
    {
        $stop = ['là', 'gì', 'và', 'của', 'cho', 'tôi', 'có', 'không', 'như', 'thế', 'nào', 'một', 'các', 'những', 'được', 'giúp', 'với', 'trong', 'khi', 'nên', 'về', 'hãy', 'anna', 'ạ', 'nhé', 'em', 'anh', 'chị'];
        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($query), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_values(array_unique(array_filter($words, fn ($w) => mb_strlen($w) >= 3 && ! in_array($w, $stop, true))));
    }
}
