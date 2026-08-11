package com.callsync.app

data class CalendarDate(val year:Int,val month:Int,val day:Int)

object JalaliCalendar {
    private val breaks=intArrayOf(-61,9,38,199,426,686,756,818,1111,1181,1210,1635,2060,2097,2192,2262,2324,2394,2456,3178)
    private fun div(a:Int,b:Int)=a/b
    private fun mod(a:Int,b:Int)=a-b*div(a,b)
    private data class Cal(val leap:Int,val gy:Int,val march:Int)
    private fun jalCal(jy:Int):Cal {
        val bl=breaks.size;val gy=jy+621;var leapJ=-14;var jp=breaks[0];var jump=0
        if(jy<jp||jy>=breaks[bl-1])throw IllegalArgumentException("سال شمسی خارج از محدوده است")
        for(i in 1 until bl){val jm=breaks[i];jump=jm-jp;if(jy<jm)break;leapJ+=div(jump,33)*8+div(mod(jump,33),4);jp=jm}
        var n=jy-jp;leapJ+=div(n,33)*8+div(mod(n,33)+3,4)
        if(mod(jump,33)==4&&jump-n==4)leapJ++
        val leapG=div(gy,4)-div((div(gy,100)+1)*3,4)-150;val march=20+leapJ-leapG
        if(jump-n<6)n=n-jump+div(jump+4,33)*33
        var leap=mod(mod(n+1,33)-1,4);if(leap==-1)leap=4
        return Cal(leap,gy,march)
    }
    private fun g2d(gy:Int,gm:Int,gd:Int):Int{var d=div((gy+div(gm-8,6)+100100)*1461,4)+div(153*mod(gm+9,12)+2,5)+gd-34840408;d-=div(div(gy+100100+div(gm-8,6),100)*3,4)-752;return d}
    private fun d2g(jdn:Int):CalendarDate{var j=4*jdn+139361631;j+=div(div(4*jdn+183187720,146097)*3,4)*4-3908;val i=div(mod(j,1461),4)*5+308;val gd=div(mod(i,153),5)+1;val gm=mod(div(i,153),12)+1;val gy=div(j,1461)-100100+div(8-gm,6);return CalendarDate(gy,gm,gd)}
    private fun j2d(jy:Int,jm:Int,jd:Int):Int{val r=jalCal(jy);return g2d(r.gy,3,r.march)+(jm-1)*31-div(jm,7)*(jm-7)+jd-1}
    private fun d2j(jdn:Int):CalendarDate {
        val g=d2g(jdn);var jy=g.year-621;val r=jalCal(jy);val jdn1f=g2d(g.year,3,r.march);var k=jdn-jdn1f
        if(k>=0){if(k<=185)return CalendarDate(jy,1+div(k,31),mod(k,31)+1);k-=186}
        else{jy--;k+=179;if(r.leap==1)k++}
        return CalendarDate(jy,7+div(k,30),mod(k,30)+1)
    }
    fun toGregorian(jy:Int,jm:Int,jd:Int):CalendarDate{require(isValid(jy,jm,jd)){"تاریخ شمسی نامعتبر است"};return d2g(j2d(jy,jm,jd))}
    fun fromGregorian(gy:Int,gm:Int,gd:Int):CalendarDate{require(gm in 1..12&&gd in 1..31);return d2j(g2d(gy,gm,gd))}
    fun isLeap(jy:Int)=jalCal(jy).leap==0
    fun monthLength(jy:Int,jm:Int)=when{jm in 1..6->31;jm in 7..11->30;jm==12&&isLeap(jy)->30;jm==12->29;else->0}
    fun isValid(jy:Int,jm:Int,jd:Int)=jy in 1..3177&&jm in 1..12&&jd in 1..monthLength(jy,jm)
    fun parse(value:String):CalendarDate{val ascii=strtr(value);val parts=ascii.split('/','-');require(parts.size==3){"فرمت تاریخ باید ۱۴۰۵/۰۵/۲۰ باشد"};return CalendarDate(parts[0].toInt(),parts[1].toInt(),parts[2].toInt()).also{require(isValid(it.year,it.month,it.day)){"تاریخ شمسی نامعتبر است"}}}
    fun format(date:CalendarDate)="%04d/%02d/%02d".format(date.year,date.month,date.day)
    private fun strtr(v:String):String{val fa="۰۱۲۳۴۵۶۷۸۹";val ar="٠١٢٣٤٥٦٧٨٩";return v.trim().map{c->when{fa.indexOf(c)>=0->('0'.code+fa.indexOf(c)).toChar();ar.indexOf(c)>=0->('0'.code+ar.indexOf(c)).toChar();else->c}}.joinToString("")}
}
