import sqlite3, json, subprocess, sys
db=sqlite3.connect(':memory:')
db.execute('CREATE TABLE demos(id INTEGER,ordering INTEGER,hits INTEGER,created TEXT)')
db.executemany('INSERT INTO demos VALUES(?,?,?,?)',[(1,2,3,'2026-11-10'),(2,1,1,'2026-11-12'),(3,1,3,'2026-11-10'),(4,3,1,'2026-11-13')])
db.row_factory=sqlite3.Row
items=list(map(dict,db.execute('SELECT * FROM demos')))
cases=json.loads(subprocess.check_output([sys.argv[1],'tests/order.php'],input=json.dumps(items).encode()))
for mode,ids in {'manual':[2,3,1,4],'latest':[4,2,3,1],'popular':[3,1,4,2]}.items():
 q=cases[mode]
 assert [r[0] for r in db.execute(q['list'])]==ids
 for i,n in enumerate(ids):
  for sql,want in zip(q[str(n)],[ids[i-1] if i else None,ids[i+1] if i+1<len(ids) else None]):
   row=db.execute(sql).fetchone()
   assert (row[0] if row else None)==want
 print(mode,'PASS')
