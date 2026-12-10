<?php

namespace App\Modules\Assistant\Providers;

use App\Modules\Assistant\Contracts\AssistantProvider;
use App\Modules\Assistant\Support\AssistantReply;
use App\Support\Demo;

/**
 * Kịch bản trả lời MÔ PHỎNG, chỉ dùng ở môi trường demo. Không gọi model nào.
 * Mọi câu trả lời được lưu is_simulated = true và hiển thị nhãn "Mô phỏng".
 */
class ScriptedDemoProvider implements AssistantProvider
{
    public function name(): string
    {
        return 'simulator';
    }

    public function complete(array $messages, array $options = []): AssistantReply
    {
        if (! Demo::enabled()) {
            return AssistantReply::unavailable('demo_disabled');
        }

        $userMessages = array_values(array_filter($messages, fn ($m) => $m['role'] === 'user'));
        $question = mb_strtolower((string) (end($userMessages)['content'] ?? ''));
        $system = implode("\n", array_column(array_filter($messages, fn ($m) => $m['role'] === 'system'), 'content'));
        $hasHealth = str_contains($system, '<du_lieu_suc_khoe>');
        $hasKnowledge = str_contains($system, '<tai_lieu');

        $reply = match (true) {
            str_contains($question, 'tóm tắt') || str_contains($question, 'chỉ số') => $hasHealth
                ? 'Dạ, em đã nhận được phần dữ liệu mà anh/chị cho phép chia sẻ. Ở bản demo em chưa gọi mô hình AI thật nên không tự nhận xét về số đo. Anh/chị có thể xem bảng “Tóm tắt dữ liệu” — mỗi chỉ số đều kèm đơn vị, nguồn và thời điểm đo.'
                : 'Dạ, hiện em chưa được chia sẻ dữ liệu sức khỏe nên không thể tóm tắt chỉ số. Anh/chị có thể bật chia sẻ trong phần “Quyền & ghi nhớ”, hoặc xem bảng “Tóm tắt dữ liệu”.',
            str_contains($question, 'bác sĩ') || str_contains($question, 'câu hỏi') => 'Dạ, trước buổi khám anh/chị có thể ghi lại: (1) điều làm mình băn khoăn nhất gần đây, (2) thuốc đang dùng và giờ uống, (3) những lần đo thấy khác thường kèm thời điểm. Bác sĩ là người đưa ra nhận định; em chỉ giúp sắp xếp thông tin.',
            str_contains($question, 'mmhg') || str_contains($question, 'huyết áp') => 'Dạ, mmHg là milimét thủy ngân, đơn vị đo áp lực của máu lên thành mạch. Huyết áp luôn gồm hai số: tâm thu (số trên) và tâm trương (số dưới). Khoảng phù hợp với từng người nên hỏi bác sĩ đang theo dõi.',
            str_contains($question, 'hoạt động') || str_contains($question, 'vận động') || str_contains($question, 'buổi sáng') => 'Dạ, vài hoạt động nhẹ buổi sáng: đi bộ chậm 10–15 phút, hít thở sâu, tưới cây, vươn vai nhẹ nhàng. Nếu thấy mệt hay chóng mặt thì nghỉ ngay ạ.',
            default => 'Dạ, em là ANNA ở chế độ demo. Em có thể giải thích đơn vị đo, gợi ý hoạt động nhẹ và giúp chuẩn bị câu hỏi cho bác sĩ. Em không chẩn đoán hay thay đổi thuốc ạ.',
        };

        if ($hasKnowledge) {
            $reply .= ' (Em có tham khảo tài liệu trong thư viện kiến thức — xem nguồn bên dưới.)';
        }

        return AssistantReply::ok($reply, 'kich-ban-demo', null, null, simulated: true);
    }
}
