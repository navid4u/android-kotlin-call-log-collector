package com.callsync.app
import androidx.room.*
@Entity(tableName="local_numbers",indices=[Index("sync_state")])data class LocalNumber(@PrimaryKey val phone:String,@ColumnInfo(name="sync_state")val state:Int=0)
@Dao interface NumberDao{@Insert(onConflict=OnConflictStrategy.IGNORE)suspend fun insert(rows:List<LocalNumber>):List<Long>;@Query("SELECT phone FROM local_numbers WHERE sync_state=0 LIMIT :n")suspend fun pending(n:Int):List<String>;@Query("UPDATE local_numbers SET sync_state=1 WHERE phone IN (:p)")suspend fun synced(p:List<String>);@Query("SELECT COUNT(*) FROM local_numbers")suspend fun total():Int;@Query("SELECT COUNT(*) FROM local_numbers WHERE sync_state=0")suspend fun pendingCount():Int;@Query("DELETE FROM local_numbers WHERE sync_state=1")suspend fun clearSynced();@Query("DELETE FROM local_numbers")suspend fun clearAll()}
@Database(entities=[LocalNumber::class],version=1,exportSchema=false)abstract class AppDatabase:RoomDatabase(){abstract fun dao():NumberDao}
