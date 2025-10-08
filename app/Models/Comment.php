<!-- 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\CommentLike;

class Comment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'body',
        'user_id',
        'commentable_id',
        'commentable_type',
        'parent_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the user that owns the comment.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the parent comment (for replies).
     */
    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    /**
     * Get the replies to this comment.
     */
    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }

    /**
     * Get the commentable model (post, etc.).
     */
    public function commentable()
    {
        return $this->morphTo();
    }

    /**
     * Scope for getting only parent comments (no parent_id).
     */
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Get the likes for this comment.
     */
    public function likes()
    {
        return $this->hasMany(CommentLike::class);
    }

    /**
     * Get the likes count for this comment.
     * Using a direct count instead of relationship to avoid subquery issues
     */
    public function getLikesCountAttribute()
    {
        return CommentLike::where('comment_id', $this->id)->count();
    }
} -->